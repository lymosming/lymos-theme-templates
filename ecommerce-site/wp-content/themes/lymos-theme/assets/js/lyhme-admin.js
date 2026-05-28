document.addEventListener('DOMContentLoaded', function() {
    const copyBtn = document.getElementById('copy-system-info');
    const textArea = document.getElementById('system-info-text');

    copyBtn.addEventListener('click', () => {
        textArea.style.display = 'block';
        textArea.select();
        document.execCommand('copy');
        textArea.style.display = 'none';

        copyBtn.textContent = '✅ Copied!';
        copyBtn.classList.add('copied');
        setTimeout(() => {
            copyBtn.textContent = '📋 Copy System Info';
            copyBtn.classList.remove('copied');
        }, 1500);
    });
});