<?php 
require_once 'includes/auth.php'; 
checkAuth(); 
include 'includes/header.php';

$questions = [
    "Tell me about yourself.",
    "What are your strengths and weaknesses?",
    "Where do you see yourself in 5 years?",
    "Why should we hire you?",
    "Describe a challenge you overcame."
];
?>

<div class="container py-5">
    <div id="interview-container" class="card card-hb p-5 mx-auto" style="max-width: 800px;">
        <div id="intro">
            <h2 class="fw-bold mb-3">AI Mock Interview 🎤</h2>
            <p>Practice your communication skills with our Gemini-powered AI. Get instant feedback on your answers.</p>
            <button onclick="startInterview()" class="btn btn-hb-yellow btn-lg">Start Interview</button>
        </div>

        <div id="qa-section" class="d-none">
            <h5 id="question-text" class="fw-bold mb-4"></h5>
            <textarea id="user-answer" class="form-control mb-3" rows="5" placeholder="Type your answer here..."></textarea>
            <div class="d-flex justify-content-between">
                <span id="question-num">Question 1 of 5</span>
                <button onclick="nextQuestion()" class="btn btn-hb-blue text-white">Next Question</button>
            </div>
        </div>

        <div id="loading" class="d-none text-center">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Gemini is analyzing your performance...</p>
        </div>

        <div id="feedback-section" class="d-none">
            <h3 class="fw-bold text-success">Feedback Result</h3>
            <div id="feedback-content" class="my-4"></div>
            <a href="dashboard.php" class="btn btn-hb-blue text-white">Return to Dashboard</a>
        </div>
    </div>
</div>

<script>
const questions = <?= json_encode($questions) ?>;
let currentIdx = 0;
let responses = [];

function startInterview() {
    document.getElementById('intro').classList.add('d-none');
    document.getElementById('qa-section').classList.remove('d-none');
    showQuestion();
}

function showQuestion() {
    document.getElementById('question-text').innerText = questions[currentIdx];
    document.getElementById('question-num').innerText = `Question ${currentIdx + 1} of ${questions.length}`;
}

async function nextQuestion() {
    const answer = document.getElementById('user-answer').value;
    if(!answer) return alert("Please type an answer.");
    
    responses.push({ q: questions[currentIdx], a: answer });
    document.getElementById('user-answer').value = '';

    if(currentIdx < questions.length - 1) {
        currentIdx++;
        showQuestion();
    } else {
        await submitToAI();
    }
}

async function submitToAI() {
    document.getElementById('qa-section').classList.add('d-none');
    document.getElementById('loading').classList.remove('d-none');

    const apiKey = "YOUR_GEMINI_API_KEY"; // Secure this in a proxy if needed
    const prompt = `Evaluate these interview answers for a fresh graduate job in the Philippines. Score each 1-10 and give improvement tips in Taglish: ${JSON.stringify(responses)}`;

    try {
        const res = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=${apiKey}`, {
            method: "POST",
            body: JSON.stringify({ contents: [{ parts: [{ text: prompt }] }] })
        });
        const data = await res.json();
        const feedback = data.candidates[0].content.parts[0].text;
        
        document.getElementById('loading').classList.add('d-none');
        document.getElementById('feedback-section').classList.remove('d-none');
        document.getElementById('feedback-content').innerText = feedback;
    } catch (e) {
        alert("AI Feedback failed. Please try again later.");
    }
}
</script>