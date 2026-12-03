// Ensure Font Awesome script is loaded before this JS if using local FA files.
// For CDN, it's fine as long as the script tag is in the HTML.

// --- 1. DOMContentLoaded Event ---
window.addEventListener('DOMContentLoaded', function() {
    console.log('Elevated Portfolio: DOM fully loaded and parsed!');

    // --- 2. JavaScript Element Selectors ---
    const pageTitle = document.getElementById('pageTitle');
    const exploreSkillsBtn = document.getElementById('exploreSkillsBtn');
    const skillMessage = document.getElementById('skillMessage');
    const skillCards = document.querySelectorAll('.skill-card'); // Select all skill cards
    const openAllSectionsBtn = document.getElementById('openAllSectionsBtn');
    const closeAllSectionsBtn = document.getElementById('closeAllSectionsBtn');
    const changeHeaderStyleBtn = document.getElementById('changeHeaderStyleBtn');
    const currentYearSpan = document.getElementById('currentYear');

    // Set current year in footer
    currentYearSpan.textContent = new Date().getFullYear();

    // --- 3. JavaScript Events & Changing HTML Content ---

    // Event Listener for the "Explore More Skills" button
    exploreSkillsBtn.addEventListener('click', function() {
        this.textContent = 'Skills Highlighted!'; // Change button text
        skillMessage.classList.remove('hidden'); // Show a message
        console.log('Explore More Skills button clicked.');
    });

    // Event Listeners for individual skill cards (mouse events)
    skillCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.classList.add('highlight'); // Add highlight class on hover
            skillMessage.textContent = `Skill: ${this.querySelector('h3').textContent} - Level: ${this.dataset.skillLevel.toUpperCase()}`;
            skillMessage.classList.remove('hidden');
            console.log(`Mouse entered ${this.querySelector('h3').textContent}`);
        });

        card.addEventListener('mouseleave', function() {
            this.classList.remove('highlight'); // Remove highlight class
            skillMessage.classList.add('hidden'); // Hide message again
            console.log(`Mouse left ${this.querySelector('h3').textContent}`);
        });

        // Optional: Double-click to toggle a permanent highlight
        card.addEventListener('dblclick', function() {
            this.classList.toggle('permanent-highlight'); // Add a class for permanent highlight
            const skillName = this.querySelector('h3').textContent;
            if (this.classList.contains('permanent-highlight')) {
                skillMessage.textContent = `${skillName} is permanently highlighted!`;
                skillMessage.classList.remove('hidden');
                console.log(`${skillName} permanently highlighted.`);
            } else {
                skillMessage.textContent = `${skillName} highlight removed.`;
                skillMessage.classList.remove('hidden');
                console.log(`${skillName} permanent highlight removed.`);
            }
        });
    });

    // Global action buttons
    openAllSectionsBtn.addEventListener('click', function() {
        const allToggleButtons = document.querySelectorAll('.section-toggle-btn');
        allToggleButtons.forEach(button => {
            // Ensure section is opened only if not already active to avoid re-triggering transitions
            if (!button.classList.contains('active')) {
                toggleSectionContent(button);
            }
        });
        console.log('Opened all sections.');
    });

    closeAllSectionsBtn.addEventListener('click', function() {
        const allToggleButtons = document.querySelectorAll('.section-toggle-btn');
        allToggleButtons.forEach(button => {
            // Ensure section is closed only if active
            if (button.classList.contains('active')) {
                toggleSectionContent(button);
            }
        });
        console.log('Closed all sections.');
    });

    // --- 4. CSS Styling via JavaScript ---
    let headerStyleToggled = false;
    changeHeaderStyleBtn.addEventListener('click', function() {
        if (!headerStyleToggled) {
            pageTitle.style.color = 'aqua';
            pageTitle.style.textShadow = '0 0 10px rgba(0, 255, 255, 0.7)';
            this.textContent = 'Reset Header Style';
            console.log('Header style changed.');
        } else {
            pageTitle.style.color = ''; // Resets to CSS defined color
            pageTitle.style.textShadow = ''; // Resets text shadow
            this.textContent = 'Change Header Style';
            console.log('Header style reset.');
        }
        headerStyleToggled = !headerStyleToggled;
    });

}); // End DOMContentLoaded

// --- 5. `toggleSectionContent` Function (called via inline onclick) ---
function toggleSectionContent(button) {
    const content = button.nextElementSibling; // The div.section-content
    const toggleIcon = button.querySelector('.toggle-icon');

    // Toggle the 'active' class on the button itself and the content for CSS styling
    button.classList.toggle('active');
    content.classList.toggle('active');

    // Update the visual indicator icon (CSS handles the content property)
    // No direct text change here, CSS handles the content: '+' / '-'
    console.log(`${button.querySelector('.btn-text').textContent} section toggled.`);
}