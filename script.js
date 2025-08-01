document.addEventListener('DOMContentLoaded', function () {
    const semesterBoxes = document.querySelectorAll('.semester-box');
    const subjectContainer = document.getElementById('subjects');
    const subjectList = document.getElementById('subject-list');
    const semesterNumber = document.getElementById('semester-number');
    
    const subjectsData = {
        1: ["Subject 1A", "Subject 1B", "Subject 1C"],
        2: ["Subject 2A", "Subject 2B", "Subject 2C"],
        3: ["Subject 3A", "Subject 3B", "Subject 3C"],
        // Add more semester data as required
    };

    // Function to display subjects when a semester is clicked
    function showSubjects(semester) {
        // Clear any existing subjects
        subjectList.innerHTML = '';

        // Get the subjects for the selected semester
        const subjects = subjectsData[semester];

        if (subjects) {
            // Display the semester number
            semesterNumber.textContent = semester;

            // Loop through subjects and create buttons for each subject
            subjects.forEach(subject => {
                const button = document.createElement('button');
                button.classList.add('subject-button');
                button.textContent = subject;
                subjectList.appendChild(button);
            });

            // Show the subject container
            subjectContainer.style.display = 'block';
        }
    }

    // Event listener for each semester box
    semesterBoxes.forEach(semesterBox => {
        semesterBox.addEventListener('click', () => {
            const semester = semesterBox.getAttribute('data-semester');
            showSubjects(semester);
        });
    });
});
