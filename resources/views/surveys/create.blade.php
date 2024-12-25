<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Survey</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #343a40;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .btn-secondary {
            color: #ffffff;
            background-color: #6c757d;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Create Survey</h1>
    <form action="{{ route('surveys.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Survey Photo Upload -->
        <div class="form-group">
            <label for="photo" class="form-label">Survey Photo</label>
            <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
        </div>

        <!-- Survey Title -->
        <div class="form-group">
            <label for="title" class="form-label">Survey Title</label>
            <input type="text" id="title" name="title" class="form-control" required>
        </div>

        <!-- Survey Description -->
        <div class="form-group">
            <label for="description" class="form-label">Survey Description</label>
            <textarea id="description" name="description" class="form-control" rows="4" required></textarea>
        </div>

        <!-- Start Date -->
        <div class="form-group">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="form-control" required>
        </div>

        <!-- End Date -->
        <div class="form-group">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" id="end_date" name="end_date" class="form-control" required>
        </div>

        <!-- Questions Section -->
        <div id="questions-container">
            <h3>Questions</h3>
            <div class="question border p-3 rounded mb-3 bg-light">
                <input type="text" name="questions[0][text]" placeholder="Enter question" class="form-control mb-2" required>
                <select name="questions[0][type]" class="form-control mb-2" onchange="handleQuestionTypeChange(this, 0)">
                    <option value="text">Text</option>
                    <option value="multiple_choice">Multiple Choice</option>
                    <option value="checkbox">Checkbox</option>
                    <option value="radio">Radio</option>
                </select>
                <div class="options-container" id="options-container-0" style="display:none;"></div>
                <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addOption(0)" style="display:none;" id="add-option-btn-0">Add Option</button>
            </div>
        </div>

        <!-- Button to add new questions -->
        <button type="button" id="add-question" class="btn btn-outline-secondary mb-3">Add Question</button>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Save Survey</button>
    </form>
</div>

<script>
    // Add new question block
    document.getElementById('add-question').addEventListener('click', function() {
        const questionsContainer = document.getElementById('questions-container');
        const questionIndex = questionsContainer.getElementsByClassName('question').length;
        const newQuestionDiv = document.createElement('div');
        newQuestionDiv.classList.add('question', 'border', 'p-3', 'rounded', 'mb-3', 'bg-light');
        newQuestionDiv.innerHTML = `
            <input type="text" name="questions[${questionIndex}][text]" placeholder="Enter question" class="form-control mb-2" required>
            <select name="questions[${questionIndex}][type]" class="form-control mb-2" onchange="handleQuestionTypeChange(this, ${questionIndex})">
                <option value="text">Text</option>
                <option value="multiple_choice">Multiple Choice</option>
                <option value="checkbox">Checkbox</option>
                <option value="radio">Radio</option>
            </select>
            <div class="options-container" id="options-container-${questionIndex}" style="display:none;"></div>
            <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addOption(${questionIndex})" style="display:none;" id="add-option-btn-${questionIndex}">Add Option</button>
        `;
        questionsContainer.appendChild(newQuestionDiv);
    });

    // Handle question type change to show or hide options
    function handleQuestionTypeChange(selectElement, questionIndex) {
        const optionsContainer = document.getElementById(`options-container-${questionIndex}`);
        const addOptionButton = document.getElementById(`add-option-btn-${questionIndex}`);
        if (["multiple_choice", "checkbox", "radio"].includes(selectElement.value)) {
            optionsContainer.style.display = 'block';
            addOptionButton.style.display = 'inline-block';
        } else {
            optionsContainer.style.display = 'none';
            addOptionButton.style.display = 'none';
            optionsContainer.innerHTML = ''; // Clear options if switching to a non-option question type
        }
    }

    // Function to add option input fields for questions
    function addOption(questionIndex) {
        const optionsContainer = document.getElementById(`options-container-${questionIndex}`);
        const optionIndex = optionsContainer.getElementsByClassName('option-input').length;
        const newOptionInput = document.createElement('input');
        newOptionInput.type = 'text';
        newOptionInput.name = `questions[${questionIndex}][options][${optionIndex}]`;
        newOptionInput.placeholder = "Enter option text";
        newOptionInput.className = "form-control mb-2 option-input";
        optionsContainer.appendChild(newOptionInput);
    }
</script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
