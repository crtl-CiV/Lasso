function toggleSection(button) {
    const section = button.parentElement;
    
    const content = section.querySelector('.content');
    
    const toggleText = button.querySelector('.toggle-text');
    const toggleIndicator = button.querySelector('.toggle-indicator');
    
    if (!button.dataset.originalText) {
        button.dataset.originalText = toggleText.textContent;
        button.dataset.originalIndicator = toggleIndicator.textContent;
    }
    
    if (content.classList.contains('active')) {
        content.classList.remove('active');
        
        if (button.dataset.originalText === 'Personal Details') {
            toggleIndicator.textContent = 'Open';
        } else if (button.dataset.originalText === 'Education') {
            toggleIndicator.textContent = '[+]';
        } else if (button.dataset.originalText === 'Skills') {
            toggleIndicator.textContent = '👁';
        }
        
        console.log(button.dataset.originalText + ' section closed');
    } else {
        content.classList.add('active');
        
        if (button.dataset.originalText === 'Personal Details') {
            toggleIndicator.textContent = 'Close';
        } else if (button.dataset.originalText === 'Education') {
            toggleIndicator.textContent = '[-]';
        } else if (button.dataset.originalText === 'Skills') {
            toggleIndicator.textContent = '👀';
        }
        
        console.log(button.dataset.originalText + ' section opened');
    }
}

window.addEventListener('DOMContentLoaded', function() {
    console.log('Portfolio page loaded successfully!');
    
    const allContents = document.querySelectorAll('.content');
    allContents.forEach(function(content) {
        content.classList.remove('active');
    });
    
    const toggleButtons = document.querySelectorAll('.toggle-btn');

    for (var i = 0; i < toggleButtons.length; i++) {
        toggleButtons[i].addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px) scale(1.02)';
        });

        toggleButtons[i].addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    }

    setTimeout(function() {
        console.log('Welcome to Rotciv\'s portfolio! Click the section buttons to explore each area.');
    }, 1000);
});

function closeAllSections() {
    const allContents = document.querySelectorAll('.content');
    const allButtons = document.querySelectorAll('.toggle-btn');

    allContents.forEach(function(content) {
        content.classList.remove('active');
    });

    allButtons.forEach(function(button) {
        const toggleIndicator = button.querySelector('.toggle-indicator');
        const sectionName = button.dataset.originalText || button.querySelector('.toggle-text').textContent;
        
        if (sectionName === 'Personal Details') {
            toggleIndicator.textContent = 'Open';
        } else if (sectionName === 'Education') {
            toggleIndicator.textContent = '[+]';
        } else if (sectionName === 'Skills') {
            toggleIndicator.textContent = '👁';
        }
    });
    
    console.log('All sections closed');
}

function openAllSections() {
    const allContents = document.querySelectorAll('.content');
    const allButtons = document.querySelectorAll('.toggle-btn');
    
    allContents.forEach(function(content) {
        content.classList.add('active');
    });
    
    allButtons.forEach(function(button) {
        const toggleIndicator = button.querySelector('.toggle-indicator');
        const sectionName = button.dataset.originalText || button.querySelector('.toggle-text').textContent;
        
        if (sectionName === 'Personal Details') {
            toggleIndicator.textContent = 'Close';
        } else if (sectionName === 'Education') {
            toggleIndicator.textContent = '[-]';
        } else if (sectionName === 'Skills') {
            toggleIndicator.textContent = '👀';
        }
    });
    
    console.log('All sections opened');
}


function handleDoubleClick(element) {
    console.log('Element was double-clicked!');
    alert('You double-clicked on: ' + element.textContent);
}

function handleKeyPress(event) {
    console.log('Key pressed: ' + event.key);
}

function handleFocus(element) {
    console.log('Element received focus: ' + element.tagName);
}

function handleBlur(element) {
    console.log('Element lost focus: ' + element.tagName);
}

function handleMouseOver(element) {
    console.log('Mouse over element');
}

function handleMouseOut(element) {
    console.log('Mouse left element');
}