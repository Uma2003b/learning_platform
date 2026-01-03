// Replace the mock data system in platform.html with real database calls

// API helper functions
async function apiCall(endpoint, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        }
    };
    
    if (data) {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(endpoint, options);
        return await response.json();
    } catch (error) {
        console.error('API Error:', error);
        return { error: 'Network error' };
    }
}

// Load data from database
async function loadSessions() {
    const data = await apiCall('api/content.php?table=sessions');
    if (!data.error) {
        renderSessions(data);
    }
}

async function loadMaterials() {
    const data = await apiCall('api/content.php?table=materials');
    if (!data.error) {
        renderMaterials(data);
    }
}

async function loadRecordings() {
    const data = await apiCall('api/content.php?table=recordings');
    if (!data.error) {
        renderRecordings(data);
    }
}

async function loadAssessments() {
    const data = await apiCall('api/content.php?table=assessments');
    if (!data.error) {
        renderAssessments(data);
    }
}

async function loadCertifications() {
    const data = await apiCall('api/content.php?table=certifications');
    if (!data.error) {
        renderCertifications(data);
    }
}

async function loadAttendance() {
    const data = await apiCall('api/content.php?table=attendance');
    if (!data.error) {
        renderAttendance(data);
    }
}

// Add new content
async function addSession(formData) {
    const data = await apiCall('api/content.php?table=sessions', 'POST', formData);
    if (data.success) {
        loadSessions();
        showMessage('Session added successfully!', 'success');
    }
}

async function addMaterial(formData) {
    const data = await apiCall('api/content.php?table=materials', 'POST', formData);
    if (data.success) {
        loadMaterials();
        showMessage('Material added successfully!', 'success');
    }
}

async function addRecording(formData) {
    const data = await apiCall('api/content.php?table=recordings', 'POST', formData);
    if (data.success) {
        loadRecordings();
        showMessage('Recording added successfully!', 'success');
    }
}

async function addAssessment(formData) {
    const data = await apiCall('api/content.php?table=assessments', 'POST', formData);
    if (data.success) {
        loadAssessments();
        showMessage('Assessment added successfully!', 'success');
    }
}

async function addCertification(formData) {
    const data = await apiCall('api/content.php?table=certifications', 'POST', formData);
    if (data.success) {
        loadCertifications();
        showMessage('Certification added successfully!', 'success');
    }
}

async function addAttendance(formData) {
    const data = await apiCall('api/content.php?table=attendance', 'POST', formData);
    if (data.success) {
        loadAttendance();
        showMessage('Attendance record added successfully!', 'success');
    }
}

// Delete content
async function deleteContent(table, id) {
    const data = await apiCall(`api/content.php?table=${table}&id=${id}`, 'DELETE');
    if (data.success) {
        // Reload the appropriate data
        switch(table) {
            case 'sessions': loadSessions(); break;
            case 'materials': loadMaterials(); break;
            case 'recordings': loadRecordings(); break;
            case 'assessments': loadAssessments(); break;
            case 'certifications': loadCertifications(); break;
            case 'attendance': loadAttendance(); break;
        }
        showMessage('Item deleted successfully!', 'success');
    }
}

// Initialize real data loading
function initializeRealData() {
    loadSessions();
    loadMaterials();
    loadRecordings();
    loadAssessments();
    loadCertifications();
    loadAttendance();
}

// Replace form handlers with real API calls
function setupRealFormHandlers() {
    // Sessions form
    document.getElementById('addSessionForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = {
            title: e.target.sessionTitle.value,
            instructor: e.target.sessionInstructor.value,
            date: e.target.sessionDate.value,
            time: e.target.sessionTime.value,
            duration: e.target.sessionDuration.value,
            description: e.target.sessionDescription.value,
            zoom_link: e.target.sessionZoomLink.value,
            meeting_id: e.target.sessionMeetingId.value,
            passcode: e.target.sessionPasscode.value,
            status: e.target.sessionStatus.value
        };
        await addSession(formData);
        e.target.reset();
    });

    // Materials form
    document.getElementById('addMaterialForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = {
            name: e.target.materialName.value,
            course: e.target.materialCourse.value,
            type: e.target.materialType.value,
            url: e.target.materialLink.value,
            file_size: e.target.materialSize.value,
            description: e.target.materialDescription.value,
            tags: e.target.materialTags.value,
            difficulty_level: e.target.materialDifficulty.value
        };
        await addMaterial(formData);
        e.target.reset();
    });

    // Recordings form
    document.getElementById('addRecordingForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = {
            title: e.target.recordingTitle.value,
            course: e.target.recordingCourse.value,
            date: e.target.recordingDate.value,
            duration: e.target.recordingDuration.value,
            url: e.target.recordingUrl.value,
            thumbnail_url: e.target.recordingThumbnail.value,
            description: e.target.recordingDescription.value,
            topics_covered: e.target.recordingTopics.value,
            quality: e.target.recordingQuality.value
        };
        await addRecording(formData);
        e.target.reset();
    });

    // Assessments form
    document.getElementById('addAssessmentForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = {
            name: e.target.assessmentName.value,
            course: e.target.assessmentCourse.value,
            type: e.target.assessmentType.value,
            due_date: e.target.assessmentDueDate.value,
            total_marks: parseInt(e.target.assessmentTotalMarks.value) || 100,
            passing_marks: parseInt(e.target.assessmentPassingMarks.value) || 60,
            github_url: e.target.assessmentGithubUrl.value,
            document_url: e.target.assessmentDocumentUrl.value,
            instructions: e.target.assessmentInstructions.value,
            rubric: e.target.assessmentRubric.value,
            estimated_time: e.target.assessmentEstimatedTime.value,
            difficulty_level: e.target.assessmentDifficulty.value
        };
        await addAssessment(formData);
        e.target.reset();
    });

    // Certifications form
    document.getElementById('addCertificationForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = {
            name: e.target.certName.value,
            course: e.target.certCourse.value,
            status: e.target.certStatus.value,
            progress: parseInt(e.target.certProgress.value),
            requirements: ''
        };
        await addCertification(formData);
        e.target.reset();
    });

    // Attendance form
    document.getElementById('addAttendanceForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = {
            student_name: e.target.attendanceStudent.value,
            course: e.target.attendanceCourse.value,
            session_name: e.target.attendanceSession.value,
            date: e.target.attendanceDate.value,
            status: e.target.attendanceStatus.value
        };
        await addAttendance(formData);
        e.target.reset();
    });
}

// Update delete function to use real API
window.deleteDocument = function(table, id) {
    if (confirm('Are you sure you want to delete this item?')) {
        deleteContent(table, id);
    }
}