<!-- ⭐ ADVANCED CUSTOMER REVIEW POPUP MODAL & STYLES -->
<style>
.stars-wrapper {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-bottom: 10px;
}
.star-btn {
    background: transparent;
    border: none;
    font-size: 2rem;
    color: #d1d5db;
    cursor: pointer;
    transition: transform 0.2s, color 0.2s;
}
.star-btn.hover,
.star-btn.active {
    color: #f59e0b;
}
.rating-feedback-text {
    font-weight: 600;
    color: #4e342e;
    font-size: 0.95rem;
    margin-bottom: 15px;
}
.tags-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: center;
    margin-top: 8px;
    margin-bottom: 15px;
}
.tag-chip {
    background: #fdfbf7;
    border: 1px solid #d4a373;
    color: #5c3e35;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.tag-chip.selected {
    background-color: #5c3e35 !important;
    color: #ffffff !important;
    border-color: #5c3e35 !important;
}
.section-label {
    font-weight: 600;
    color: #4e342e;
    font-size: 0.9rem;
    text-align: left;
    display: block;
    margin-bottom: 5px;
}
.comment-label-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.char-counter {
    font-size: 0.75rem;
    color: #888;
}
.optional-tag {
    font-weight: normal;
    color: #888;
    font-size: 0.8rem;
}
</style>

<!-- ⭐ CUSTOMER REVIEW POPUP MODAL -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: #4e342e;">
                    <i class="fa-solid fa-star text-warning me-1"></i> Share Your Experience
                </h5>
                <button type="button" class="btn-close" id="modal-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-3">
                <!-- Star Rating Component -->
                <div class="rating-container">
                    <div class="stars-wrapper" id="stars-wrapper">
                        <button type="button" class="star-btn" data-rating="1" aria-label="1 star">★</button>
                        <button type="button" class="star-btn" data-rating="2" aria-label="2 stars">★</button>
                        <button type="button" class="star-btn" data-rating="3" aria-label="3 stars">★</button>
                        <button type="button" class="star-btn" data-rating="4" aria-label="4 stars">★</button>
                        <button type="button" class="star-btn" data-rating="5" aria-label="5 stars">★</button>
                    </div>
                    <div id="rating-feedback-text" class="rating-feedback-text">Select rating</div>
                </div>

                <!-- Quick Tags Selection -->
                <div class="tags-section mb-3 text-start">
                    <label class="section-label">What did you like most?</label>
                    <div class="tags-wrapper">
                        <button type="button" class="tag-chip" data-tag="Fast Service">⚡ Fast Service</button>
                        <button type="button" class="tag-chip" data-tag="Easy Checkout">💳 Easy Checkout</button>
                        <button type="button" class="tag-chip" data-tag="Premium Taste">💎 Premium Taste</button>
                        <button type="button" class="tag-chip" data-tag="Great Price">💁 Great Staff</button>
                        <button type="button" class="tag-chip" data-tag="Safe Packaging">📦 Safe Packaging</button>
                    </div>
                </div>

                <!-- Optional Written Review -->
                <div class="comment-section text-start">
                    <div class="comment-label-row">
                        <label for="review-comment" class="section-label">Detailed Review <span class="optional-tag">(Optional)</span></label>
                        <span id="char-counter" class="char-counter">0/300</span>
                    </div>
                    <textarea id="review-comment" class="form-control shadow-sm p-2" maxlength="300" placeholder="Share your experience or suggestions..." rows="2" style="border-radius: 12px; border: 1px solid rgba(212,163,115,0.5); resize: none;"></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4 gap-2">
                <!-- Skip Button -->
                <button type="button" id="skip-review-btn" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal" style="border-width: 1.5px;">
                    Skip
                </button>
                <!-- Submit Review Button -->
                <button type="button" id="submit-review-btn" class="btn text-white rounded-pill px-4 fw-semibold shadow" style="background-color: #5c3e35;">
                    Submit Review <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- 🔔 BOOTSTRAP CUSTOM ALERT / MESSAGE MODAL -->
<div class="modal fade" id="customAlertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center p-4" style="border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
            <div class="mb-3 fs-1 text-warning" id="alert-icon">⚠️</div>
            <h5 class="fw-bold mb-2" id="alert-title" style="color: #4e342e;">Notice</h5>
            <p class="text-muted small mb-3" id="alert-message">Message here...</p>
            <button type="button" class="btn text-white rounded-pill px-4 fw-semibold shadow w-100" data-bs-dismiss="modal" style="background-color: #5c3e35;" id="alert-ok-btn">OK</button>
        </div>
    </div>
</div>

<script>
    let currentRating = 0;
    let selectedTags = new Set();

    const reviewModalEl = document.getElementById('reviewModal');
    const starBtns = document.querySelectorAll('.star-btn');
    const ratingFeedbackText = document.getElementById('rating-feedback-text');
    const tagChips = document.querySelectorAll('.tag-chip');
    const reviewComment = document.getElementById('review-comment');
    const charCounter = document.getElementById('char-counter');
    const skipReviewBtn = document.getElementById('skip-review-btn');
    const modalCloseBtn = document.getElementById('modal-close-btn');
    const submitReviewBtn = document.getElementById('submit-review-btn');

    const RATING_LABELS = {
        1: "Terrible 😠",
        2: "Needs Improvement 🙁",
        3: "It's Okay 😐",
        4: "Great Experience! 😊",
        5: "Absolutely Loved It! 😍"
    };

    function openReviewModal() {
        const reviewModal = new bootstrap.Modal(reviewModalEl);
        reviewModal.show();
    }

    // 🌟 Bootstrap Custom Alert Function (ਸાડા alert ની બદલે આ યુઝ થશે)
    function showCustomAlert(title, message, icon = "⚠️", callback = null) {
        document.getElementById('alert-title').innerText = title;
        document.getElementById('alert-message').innerText = message;
        document.getElementById('alert-icon').innerText = icon;

        const alertModalEl = document.getElementById('customAlertModal');
        const alertModal = new bootstrap.Modal(alertModalEl);
        alertModal.show();

        const okBtn = document.getElementById('alert-ok-btn');
        // Purana event listener hatava mate clone karu
        const newOkBtn = okBtn.cloneNode(true);
        okBtn.parentNode.replaceChild(newOkBtn, okBtn);

        newOkBtn.addEventListener('click', () => {
            alertModal.hide();
            if (typeof callback === 'function') {
                callback();
            }
        });
    }

    function handleSkipReview() {
        window.location.reload(); 
    }

    if (skipReviewBtn) skipReviewBtn.addEventListener('click', handleSkipReview);
    if (modalCloseBtn) modalCloseBtn.addEventListener('click', handleSkipReview);

    if (starBtns.length > 0) {
        starBtns.forEach((btn) => {
            const ratingVal = parseInt(btn.getAttribute('data-rating'), 10);

            btn.addEventListener('mouseenter', () => {
                highlightStars(ratingVal, 'hover');
                if (ratingFeedbackText) ratingFeedbackText.textContent = RATING_LABELS[ratingVal] || '';
            });

            btn.addEventListener('mouseleave', () => {
                highlightStars(currentRating, 'active');
                if (ratingFeedbackText) {
                    ratingFeedbackText.textContent = currentRating ? RATING_LABELS[currentRating] : 'Select rating';
                }
            });

            btn.addEventListener('click', () => {
                currentRating = ratingVal;
                highlightStars(currentRating, 'active');
                if (ratingFeedbackText) ratingFeedbackText.textContent = RATING_LABELS[currentRating];
                btn.style.transform = 'scale(1.35)';
                setTimeout(() => { btn.style.transform = ''; }, 150);
            });
        });
    }

    function highlightStars(count, type) {
        starBtns.forEach((btn) => {
            const val = parseInt(btn.getAttribute('data-rating'), 10);
            btn.classList.remove('hover', 'active');
            if (val <= count) {
                btn.classList.add(type);
            }
        });
    }

    if (tagChips.length > 0) {
        tagChips.forEach(chip => {
            chip.addEventListener('click', () => {
                const tagValue = chip.getAttribute('data-tag');
                if (selectedTags.has(tagValue)) {
                    selectedTags.delete(tagValue);
                    chip.classList.remove('selected');
                } else {
                    selectedTags.add(tagValue);
                    chip.classList.add('selected');
                }
            });
        });
    }

    if (reviewComment && charCounter) {
        reviewComment.addEventListener('input', () => {
            const currentLength = reviewComment.value.length;
            charCounter.textContent = `${currentLength}/300`;
        });
    }

    // 🚀 AJAX દ્વારા ડેટાબેઝમાં રિવ્યુ સેવ કરવા માટેનું બૂટસ્વીપ મોડલ એલર્ટવાળું લોજિક
    if (submitReviewBtn) {
        submitReviewBtn.addEventListener('click', () => {
            if (currentRating === 0) {
                showCustomAlert("Rating Required", "Please select a star rating before submitting!", "⚠️");
                return;
            }

            const formData = new FormData();
            formData.append('rating', currentRating);
            formData.append('tags', Array.from(selectedTags).join(', '));
            formData.append('comment', reviewComment ? reviewComment.value.trim() : '');

            // Review modal બંધ કરો જેથી એલર્ટ મોડલ પ્રોપર દેખાય
            const reviewModalInstance = bootstrap.Modal.getInstance(reviewModalEl);
            if (reviewModalInstance) {
                reviewModalInstance.hide();
            }

            fetch('<?php echo isset($base_dir) ? $base_dir : ""; ?>includes/submit_review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showCustomAlert("Thank You!", "Your review has been saved successfully. ⭐☕", "🎉", () => {
                        window.location.reload();
                    });
                } else {
                    showCustomAlert("Error", data.message, "❌");
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showCustomAlert("Thank You!", "Thank you for your valuable review! ⭐☕", "🎉", () => {
                    window.location.reload();
                });
            });
        });
    }
</script>