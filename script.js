// let currentGender = 'female';
// let selectedTop = null;
// let selectedBottom = null;
// let selectedFoot = null;
// let currentSkin = '1';

// let isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
// let isUser = <?php echo $isUser ? 'true' : 'false'; ?>;

// // Position settings for male and female
// const positionSettings = {
//     female: {
//         top: { position: '7.1%', size: '34%' },
//         bottom: { position: '8.9%', size: '37.2%' }
//     },
//     male: {
//         top: { position: '7.2%', size: '39.9%' },
//         bottom: { position: '6.9%', size: '40%' }
//     }
// };

// // DOM Elements
// const searchInput = document.querySelector('.search-bar input');
// const searchClear = document.querySelector('.search-clear');
// const skinColors = document.querySelector('.skin-colors');
// const genderButtons = document.querySelectorAll('.avatar-gender-btn');
// const topLayer = document.getElementById('top-layer');
// const bottomLayer = document.getElementById('bottom-layer');
// const footLayer = document.getElementById('foot-layer');
// const loginModal = document.getElementById('loginModal');

// document.addEventListener('DOMContentLoaded', function() {
//     initializePage();
//     setupEventListeners();
// });

// function setupEventListeners() {
//     // Gender selection
//     genderButtons.forEach(button => {
//         button.addEventListener('click', function() {
//             genderButtons.forEach(btn => btn.classList.remove('active'));
//             this.classList.add('active');
//             currentGender = this.dataset.gender;
            
//             // Clear search when switching genders
//             searchInput.value = '';
//             resetSearch();
            
//             // Clear selected items when switching gender
//             clearAllSelections();
            
//             updateAvatarVisibility();
//             updateClothingVisibility();
//         });
//     });

//     // Skin selection
//     document.querySelectorAll('.skin-btn').forEach(button => {
//         button.addEventListener('click', function() {
//             // Remove active class from all buttons
//             skinColors.querySelectorAll('.skin-btn').forEach(btn => {
//                 btn.classList.remove('active');
//             });
            
//             // Add active class to clicked button
//             this.classList.add('active');
//             currentSkin = this.dataset.skin;
//             updateAvatarVisibility();
//         });
//     });
    
//     // Item selection with toggle functionality
// document.querySelectorAll('.item-card').forEach(card => {
//     card.addEventListener('click', function() {
//         // Don't allow selection of out-of-stock items
//         if (this.classList.contains('out-of-stock')) {
//             // Show a message that the item is out of stock
//             alert('This item is out of stock and cannot be selected.');
//             return;
//         }
        
//         const category = this.closest('.category-section').dataset.category;
//         const clothingPath = this.dataset.path;
        
//         // Toggle selection
//         if (this.classList.contains('active')) {
//             // Remove active class and clear selection
//             this.classList.remove('active');
//             clearSelection(category);
//         } else {
//             // Remove active class from all items in this category
//             document.querySelectorAll(`.category-section[data-category="${category}"] .item-card:not(.out-of-stock)`)
//                 .forEach(c => c.classList.remove('active'));
            
//             // Add active class to this item
//             this.classList.add('active');
//             setSelection(category, clothingPath);
//         }
        
//         applyOutfit();
//     });
// });
    
//     // Search functionality
//     searchInput.addEventListener('input', performSearch);
//     searchClear.addEventListener('click', resetSearch);
    
//     // Save outfit functionality
// document.getElementById('save-outfit-btn').addEventListener('click', handleSaveOutfit);
// document.getElementById('confirm-save').addEventListener('click', confirmSaveOutfit);
// document.getElementById('cancel-save').addEventListener('click', function() {
//     hideSaveOutfitModal();
// });
// document.getElementById('closeModal').addEventListener('click', function() {
//     document.getElementById('loginModal').style.display = 'none';
// });

//     // Close modal when clicking outside
//     loginModal.addEventListener('click', function(e) {
//         if (e.target === this) {
//             this.style.display = 'none';
//         }
//     });
    
//     // Favorite button click handlers
//     document.querySelectorAll('.favorite-btn').forEach(btn => {
//         btn.addEventListener('click', function(e) {
//             e.stopPropagation(); // Prevent triggering item selection
            
//             // Don't allow favoriting out-of-stock items
//             const card = this.closest('.item-card');
//             if (card.classList.contains('out-of-stock')) {
//                 alert('This item is out of stock and cannot be favorited.');
//                 return;
//             }
            
//             if (!isUser) {
//                 showLoginModal();
//                 return;
//             }
            
//             const itemId = card.dataset.id;
//             toggleFavorite(itemId, card, this);
//         });
//     });
// }

// function handleSaveOutfit() {
//     if (!isUser) {
//         showLoginModal();
//         return;
//     }
    
//     if (!selectedTop && !selectedBottom) {
//         alert('Please select at least one clothing item to save your outfit.');
//         return;
//     }
    
//     // Show modal instead of inline form
//     showSaveOutfitModal();
// }

// function showSaveOutfitModal() {
//     const modal = document.getElementById('saveOutfitModal');
//     modal.style.display = 'flex';
//     document.getElementById('outfit-name').value = '';
//     document.getElementById('outfit-name').focus();
// }

// function hideSaveOutfitModal() {
//     const modal = document.getElementById('saveOutfitModal');
//     modal.style.display = 'none';
// }

// function confirmSaveOutfit() {
//     const outfitName = document.getElementById('outfit-name').value.trim();
    
//     if (!outfitName) {
//         alert('Please enter a name for your outfit.');
//         return;
//     }
    
//     // Get item IDs for selected items
//     const topItemId = selectedTop ? getItemIdFromPath(selectedTop) : null;
//     const bottomItemId = selectedBottom ? getItemIdFromPath(selectedBottom) : null;
    
//     saveOutfit(outfitName, topItemId, bottomItemId);
// }

// function getItemIdFromPath(path) {
//     // Find the item card that has this image path and get its ID
//     const itemCard = document.querySelector(`.item-card[data-path="${path}"]`);
//     return itemCard ? itemCard.dataset.id : null;
// }

// function cancelSaveOutfit() {
//     document.getElementById('outfit-name-input').style.display = 'none';
//     document.getElementById('outfit-name').value = '';
// }
// function clearAllSelections() {
//     // Clear all active selections
//     document.querySelectorAll('.item-card.active').forEach(card => {
//         card.classList.remove('active');
//     });
    
//     // Reset selections
//     selectedTop = null;
//     selectedBottom = null;
//     selectedFoot = null;
    
//     // Clear clothing layers
//     topLayer.classList.add('inactive');
//     bottomLayer.classList.add('inactive');
//     footLayer.classList.add('inactive');
    
//     // Also clear the image sources to prevent caching issues
//     topLayer.src = '';
//     bottomLayer.src = '';
//     footLayer.src = '';
// }

// function saveOutfit(name, topItemId, bottomItemId) {
//     // AJAX call to save the outfit
//     fetch('save_outfit.php', {
//         method: 'POST',
//         headers: {
//             'Content-Type': 'application/x-www-form-urlencoded',
//         },
//         body: new URLSearchParams({
//             name: name,
//             top_item_id: topItemId || '',
//             bottom_item_id: bottomItemId || ''
//         })
//     })
//     .then(response => response.json())
//     .then(data => {
//         if (data.success) {
//             alert('Outfit saved successfully!');
//             hideSaveOutfitModal();
//         } else {
//             alert('Error saving outfit: ' + data.message);
//         }
//     })
//     .catch(error => {
//         console.error('Error:', error);
//         alert('An error occurred while saving the outfit.');
//     });
// }

// function toggleFavorite(itemId, card, button) {
//     // Create form data
//     const formData = new FormData();
//     formData.append('item_id', itemId);
    
//     fetch('favorite_item.php', {
//         method: 'POST',
//         body: formData
//     })
//     .then(response => response.json())
//     .then(data => {
//         if (data.success) {
//             // Toggle the active class and heart icon
//             button.classList.toggle('active');
//             const heartIcon = button.querySelector('i');
//             heartIcon.classList.toggle('far');
//             heartIcon.classList.toggle('fas');
            
//             // Show success message
//             alert(data.message);
//         } else {
//             alert('Error: ' + data.message);
//         }
//     })
//     .catch(error => {
//         console.error('Error:', error);
//         alert('An error occurred while updating favorites.');
//     });
// }

// function showLoginModal() {
//     loginModal.style.display = 'flex';
// }

// function initializePage() {
//     updateAvatarVisibility();
//     updateClothingVisibility();
// }

// function updateAvatarVisibility() {
//     // Hide all avatars first
//     document.querySelectorAll('.avatar-img').forEach(img => {
//         img.classList.add('inactive');
//     });
    
//     // Show the selected avatar
//     const avatarId = `${currentGender}-skin${currentSkin}`;
//     const avatar = document.getElementById(avatarId);
//     if (avatar) {
//         avatar.classList.remove('inactive');
//     }
// }

// function updateClothingVisibility() {
//     // Show/hide the appropriate clothing sections
//     document.querySelectorAll('.category-section').forEach(section => {
//         if (section.classList.contains(`${currentGender}-clothing`)) {
//             section.classList.remove('inactive');
//         } else {
//             section.classList.add('inactive');
//         }
//     });
// }

// function setSelection(category, path) {
//     switch(category) {
//         case 'top':
//             selectedTop = path;
//             break;
//         case 'bottom':
//             selectedBottom = path;
//             break;
//         case 'footwear':
//             selectedFoot = path;
//             break;
//     }
// }

// function clearSelection(category) {
//     switch(category) {
//         case 'top':
//             selectedTop = null;
//             break;
//         case 'bottom':
//             selectedBottom = null;
//             break;
//         case 'footwear':
//             selectedFoot = null;
//             break;
//     }
// }

// function applyOutfit() {
//     // Clear all layers first
//     topLayer.classList.add('inactive');
//     bottomLayer.classList.add('inactive');
//     footLayer.classList.add('inactive');
    
//     // Apply top layer if selected
//     if (selectedTop) {
//         topLayer.src = selectedTop;
//         topLayer.classList.remove('inactive');
//         applyPositioning(topLayer, 'top');
//     }
    
//     // Apply bottom layer if selected
//     if (selectedBottom) {
//         bottomLayer.src = selectedBottom;
//         bottomLayer.classList.remove('inactive');
//         applyPositioning(bottomLayer, 'bottom');
//     }
    
//     // Apply foot layer if selected
//     if (selectedFoot) {
//         footLayer.src = selectedFoot;
//         footLayer.classList.remove('inactive');
//         applyPositioning(footLayer, 'foot');
//     }
// }

// function applyPositioning(layer, type) {
//     const settings = positionSettings[currentGender][type];
//     if (settings) {
//         layer.style.top = settings.position;
//         layer.style.width = settings.size;
//     }
// }

// function performSearch() {
//     const searchTerm = searchInput.value.toLowerCase().trim();
    
//     // Show/hide clear button based on search term
//     searchClear.style.display = searchTerm ? 'block' : 'none';
    
//     // Search through all items
//     document.querySelectorAll('.item-card').forEach(card => {
//         const itemName = card.querySelector('.item-name').textContent.toLowerCase();
//         const itemCategory = card.closest('.category-section').dataset.category;
        
//         // Check if item matches search term and is in current gender category
//         const isVisible = itemName.includes(searchTerm) && 
//                          card.closest('.category-section').classList.contains(`${currentGender}-clothing`);
        
//         card.style.display = isVisible ? 'flex' : 'none';
//     });
// }

// function resetSearch() {
//     searchInput.value = '';
//     searchClear.style.display = 'none';
    
//     // Show all items for current gender
//     document.querySelectorAll('.item-card').forEach(card => {
//         const isCurrentGender = card.closest('.category-section').classList.contains(`${currentGender}-clothing`);
//         card.style.display = isCurrentGender ? 'flex' : 'none';
//     });
// }