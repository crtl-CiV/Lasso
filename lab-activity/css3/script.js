// Function to toggle section visibility
function toggleSection(button) {
    // Get the parent section element
    const section = button.parentElement;
    
    // Get the content div within the section
    const content = section.querySelector('.content');
    
    // Get the toggle text span
    const toggleText = button.querySelector('.toggle-text');
    
    // Store the original toggle text if not already stored
    if (!button.dataset.originalText) {
        button.dataset.originalText = toggleText.textContent;
    }
    
    // Toggle the 'active' class to show/hide the content
    if (content.classList.contains('active')) {
        // Close the section
        content.classList.remove('active');
        
        // Restore original text
        toggleText.textContent = button.dataset.originalText;
        
        // Console feedback for learning purposes
        console.log(button.dataset.originalText + ' section closed');
    } else {
        // Open the section
        content.classList.add('active');
        
        // Change text to "Close"
        toggleText.textContent = 'Close';
        
        // Console feedback for learning purposes
        console.log(button.dataset.originalText + ' section opened');
    }
}

// Ensure all sections are closed on page load
window.addEventListener('DOMContentLoaded', function() {
    console.log('Portfolio page loaded successfully!');
    
    // Get all content divs and make sure they're closed
    const allContents = document.querySelectorAll('.content');
    allContents.forEach(function(content) {
        content.classList.remove('active');
    });
    
    // Add hover effects to toggle buttons for better interactivity
    const toggleButtons = document.querySelectorAll('.toggle-btn');
    
    // Loop through each toggle button
    for (var i = 0; i < toggleButtons.length; i++) {
        // Add mouseenter event (when mouse enters button area)
        toggleButtons[i].addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px) scale(1.02)';
        });
        
        // Add mouseleave event (when mouse leaves button area)
        toggleButtons[i].addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    }
    
    // Welcome message for learning purposes
    setTimeout(function() {
        console.log('Welcome to Rotciv\'s portfolio! Click the section buttons to explore each area.');
    }, 1000);
});

// Additional functions for learning different JavaScript concepts

// Function to close all sections (bonus functionality)
function closeAllSections() {
    const allContents = document.querySelectorAll('.content');
    const allButtons = document.querySelectorAll('.toggle-btn');
    
    // Close all content areas
    allContents.forEach(function(content) {
        content.classList.remove('active');
    });
    
    // Reset all button texts
    allButtons.forEach(function(button) {
        const toggleText = button.querySelector('.toggle-text');
        if (button.dataset.originalText) {
            toggleText.textContent = button.dataset.originalText;
        }
    });
    
    console.log('All sections closed');
}

// Function to open all sections (bonus functionality)
function openAllSections() {
    const allContents = document.querySelectorAll('.content');
    const allButtons = document.querySelectorAll('.toggle-btn');
    
    // Open all content areas
    allContents.forEach(function(content) {
        content.classList.add('active');
    });
    
    // Set all button texts to "Close"
    allButtons.forEach(function(button) {
        const toggleText = button.querySelector('.toggle-text');
        if (!button.dataset.originalText) {
            button.dataset.originalText = toggleText.textContent;
        }
        toggleText.textContent = 'Close';
    });
    
    console.log('All sections opened');
}

// Example of different event types for learning purposes

// Double click event example
function handleDoubleClick(element) {
    console.log('Element was double-clicked!');
    alert('You double-clicked on: ' + element.textContent);
}

// Key press event example (you can add this to input fields)
function handleKeyPress(event) {
    console.log('Key pressed: ' + event.key);
}

// Focus and blur events for form elements
function handleFocus(element) {
    console.log('Element received focus: ' + element.tagName);
}

function handleBlur(element) {
    console.log('Element lost focus: ' + element.tagName);
}

// Mouse events for learning
function handleMouseOver(element) {
    console.log('Mouse over element');
}

function handleMouseOut(element) {
    console.log('Mouse left element');
}