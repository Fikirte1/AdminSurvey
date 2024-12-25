<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Survey;
use App\Models\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SurveyController extends Controller
{
    /**
     * Display a listing of surveys.
     */
    public function index()
    {
        try {
            $surveys = Survey::with('questions')->get();
            return response()->json($surveys, 200);
        } catch (\Exception $e) {
            Log::error('Error fetching surveys: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to fetch surveys.'], 500);
        }
    }

    /**
     * Show the form for creating a new survey.
     */
    public function create()
    {
        return view('surveys.create');
    }

    /**
     * Store a newly created survey in storage.
     */
    public function store(Request $request)
    {
        // Validate request data
        $validated = $request->validate([
            'photo' => 'nullable|image|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'questions' => 'required|array',
            'questions.*.text' => 'required|string|max:255',
            'questions.*.type' => 'required|in:text,multiple_choice,checkbox,radio',
            'questions.*.options' => 'nullable|array',
            'questions.*.options.*' => 'required_if:questions.*.type,multiple_choice,checkbox,radio|string|max:255',
        ]);
    
        // Save survey data
        $survey = Survey::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);
    
        // Save photo
        // if ($request->hasFile('photo')) {
        //     $path = $request->file('photo')->store('survey_photos', 'public');
        //     $survey->photo = $path;
        //     $survey->save();
        // }
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('survey_photos', 'public');
            $survey->photo_path = $path;
            $survey->save();
        }
        // Save questions and options
        foreach ($validated['questions'] as $questionData) {
            $question = $survey->questions()->create([
                'text' => $questionData['text'],
                'type' => $questionData['type'],
            ]);
    
            if (!empty($questionData['options'])) {
                foreach ($questionData['options'] as $option) {
                    $question->options()->create(['text' => $option]);
                }
            }
        }
    
        return redirect()->route('surveys.index')->with('success', 'Survey created successfully!');
    }
    

    /**
     * Update the specified survey in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Validate the incoming data
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'photo' => 'nullable|image|max:2048',
            ]);
    
            // Find the survey by ID
            $survey = Survey::findOrFail($id);
    
            // Update the survey
            $survey->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
            ]);
    
            // Save the new photo if uploaded
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('survey_photos', 'public');
                $survey->photo = $path;
                $survey->save();
            }
    
            return redirect()->route('surveys.index')->with('success', 'Survey updated successfully!');
        } catch (\Exception $e) {
            Log::error('Error updating survey: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update survey. Please try again.']);
        }
    }
    
    
    /**
     * Remove the specified survey from storage.
     */
    public function destroy($id)
    {
        $survey = Survey::findOrFail($id); // Find the survey by ID
    
        // Delete the survey
        $survey->delete();
    
        return redirect()->route('surveys.index')->with('success', 'Survey deleted successfully!');
    }
    
    /**
 * Show the form for editing the specified survey.
 */
public function edit($id)
{
    // Find the survey by its ID or return a 404 error if not found
    $survey = Survey::findOrFail($id);

    // Pass the survey to the view
    return view('surveys.edit', compact('survey'));
}

    /**
     * Show a specific survey with questions and options.
     */
    // public function show($id)
    // {
    //     // Find the survey by ID, or return an error if not found
    //     $survey = Survey::find($id);
    
    //     // If survey is not found, redirect to the survey index with an error message
    //     if (!$survey) {
    //         return redirect()->route('surveys.index')->with('error', 'Survey not found');
    //     }
    
    //     // Pass the survey to the view
    //     return view('surveys.show', compact('survey'));
    // }
    

    public function show($id)
{
    $survey = Survey::with('questions.options')->find($id);

    if (!$survey) {
        return response()->json(['error' => 'Survey not found'], 404);
    }

    // Add the full URL of the photo to the response
    $survey->photo_url = asset('storage/' . $survey->photo_path);

    return response()->json($survey);
}


    public function search(Request $request)
    {
        $query = $request->input('query');
        $surveys = Survey::where('title', 'LIKE', "%{$query}%")
                         ->orWhere('description', 'LIKE', "%{$query}%")
                         ->get();
        return view('surveys.search', compact('surveys'));
    }
    

    public function export()
    {
        $surveys = Survey::all();
        $csvData = '';
    
        foreach ($surveys as $survey) {
            $csvData .= implode(',', [$survey->id, $survey->title, $survey->description, $survey->start_date, $survey->end_date]) . "\n";
        }
    
        Storage::disk('local')->put('exports/surveys.csv', $csvData);
    
        return response()->download(storage_path('app/exports/surveys.csv'));
    }
    
    /**
     * Submit survey responses.
     */
    public function submitSurvey(Request $request, $surveyId)
    {
        try {
            $survey = Survey::findOrFail($surveyId);

            foreach ($request->input('responses', []) as $questionId => $responseText) {
                Response::create([
                    'survey_id' => $surveyId,
                    'question_id' => $questionId,
                    'response' => $responseText,
                ]);
            }

            return response()->json(['message' => 'Survey responses submitted successfully'], 200);
        } catch (\Exception $e) {
            Log::error('Error submitting survey: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to submit survey responses.'], 500);
        }
    }

    public function published()
{
    $surveys = Survey::where('status', 'published')->get();
    return view('surveys.published', compact('surveys'));
}

public function draft()
{
    $surveys = Survey::where('status', 'draft')->get();
    return view('surveys.draft', compact('surveys'));
}

    // public function published()
    // {
    //     return view('surveys.published');
    // }

    // public function draft()
    // {
    //     return view('surveys.draft');
    // }
    public function adminList()
    {
        $surveys = Survey::all();
        return view('list.list-survey', compact('surveys'));
    }
    public function indexx()
    {
        return view('users.index');
    }
    public function indexxx()
    {
        return view('reports.index');
    }
}
