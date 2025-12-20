document.addEventListener("DOMContentLoaded", () => {
    const btn = document.querySelector(".listen-content__button");
    const bar = document.querySelector(".listen-content__progress-bar");
    const timeLeft = document.querySelector(".listen-content__timeleft");

    if (!btn) return;

    let utterance = null;
    let isPlaying = false;
    let startTime = null;
    let estimatedDuration = 0;

    function getTextToRead() {
        // Pega todo o texto do content, sem tags
        const el = document.querySelector('.content article');
        return el ? el.innerText : "";
    }

    function estimateDuration(text) {
        const words = text.trim().split(/\s+/).length;
        const wpm = 160; // velocidade média de fala
        return (words / wpm) * 60 * 1000; // ms
    }

    function formatTime(ms) {
        const sec = Math.max(0, Math.round(ms / 1000));
        const m = String(Math.floor(sec / 60)).padStart(2, "0");
        const s = String(sec % 60).padStart(2, "0");
        return `${m}:${s}`;
    }

    function startReading() {
        const text = getTextToRead();
        utterance = new SpeechSynthesisUtterance(text);

        estimatedDuration = estimateDuration(text);
        startTime = Date.now();

        utterance.onend = stopReading;

        speechSynthesis.speak(utterance);
        isPlaying = true;

        btn.classList.add("is-playing");
        btn.querySelector("span").textContent = "Stop";

        updateProgress();
    }

    function stopReading() {
        speechSynthesis.cancel();
        isPlaying = false;
        btn.classList.remove("is-playing");
        btn.querySelector("span").textContent = "Hear text";
        bar.style.width = "0%";
        timeLeft.textContent = "00:00";
    }

    function updateProgress() {
        if (!isPlaying) return;

        const elapsed = Date.now() - startTime;
        const percent = Math.min(100, (elapsed / estimatedDuration) * 100);
        bar.style.width = percent + "%";

        const remaining = estimatedDuration - elapsed;
        timeLeft.textContent = formatTime(remaining);

        if (percent < 100) {
            requestAnimationFrame(updateProgress);
        }
    }

    btn.addEventListener("click", () => {
        if (isPlaying) {
            stopReading();
        } else {
            startReading();
        }
    });

    // ⭐ Atualizar tempo estimado no load
    const previewText = getTextToRead();
    const previewDuration = estimateDuration(previewText);
    timeLeft.textContent = formatTime(previewDuration);
});