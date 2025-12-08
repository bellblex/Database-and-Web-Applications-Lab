export function setupProfileModal() {
    const profileModal = document.querySelector('[data-profile-modal]');
    const openButtons = document.querySelectorAll('[data-open-profile-modal]');
    const closeButtons = document.querySelectorAll('[data-close-profile-modal]');
    
    const profileNameInput = document.getElementById('profile-username');
    const profilePictureInput = document.getElementById('profile-picture-input');
    const profilePicturePreview = document.querySelector('[data-profile-picture-preview]');
    const defaultProfilePictureUrl = profilePicturePreview?.dataset.profilePictureDefault;
    const removeProfilePictureInput = document.querySelector('[data-remove-profile-picture-input]');
    const removeProfilePictureButton = document.querySelector('[data-remove-profile-picture]');
    
    let profilePictureObjectUrl = null;

    if (!profileModal) return; // Prevent errors on pages without this modal

    const openModal = () => {
        profileModal.classList.remove("hidden");
        profileModal.style.display = "flex";
        document.body.classList.add("overflow-hidden");
        profileNameInput?.focus();
    };

    const closeModal = () => {
        profileModal.classList.add("hidden");
        profileModal.style.display = "none";
        document.body.classList.remove("overflow-hidden");
    };

    // OPEN BUTTONS
    openButtons.forEach(btn => btn.addEventListener("click", openModal));
    closeButtons.forEach(btn => btn.addEventListener("click", closeModal));

    profileModal.addEventListener("click", e => {
        if (e.target === profileModal) closeModal();
    });

    document.addEventListener("keydown", e => {
        if (e.key === "Escape") closeModal();
    });

    // OPEN AUTOMATICALLY IF THERE WERE ERRORS
    if (document.getElementById("profile-modal-open-on-error")) {
        openModal();
    }

    // PROFILE PICTURE PREVIEW
    profilePictureInput?.addEventListener("change", () => {
        if (!profilePictureInput.files?.length) return;

        if (profilePictureObjectUrl) {
            URL.revokeObjectURL(profilePictureObjectUrl);
        }

        profilePictureObjectUrl = URL.createObjectURL(profilePictureInput.files[0]);
        profilePicturePreview.src = profilePictureObjectUrl;

        removeProfilePictureInput.value = "0";
        removeProfilePictureButton.disabled = false;
    });

    // REMOVE PROFILE PICTURE
    removeProfilePictureButton?.addEventListener("click", () => {
        if (!defaultProfilePictureUrl) return;

        if (profilePictureObjectUrl) {
            URL.revokeObjectURL(profilePictureObjectUrl);
        }

        profilePictureInput.value = "";
        profilePicturePreview.src = defaultProfilePictureUrl;
        removeProfilePictureInput.value = "1";

        removeProfilePictureButton.disabled = true;
    });


        // PASSWORD TOGGLE
    const passwordToggle = document.querySelector('[data-password-toggle]');
    const passwordSection = document.querySelector('[data-password-section]');

    if (passwordToggle && passwordSection) {
        passwordToggle.addEventListener("click", () => {
            passwordSection.classList.remove("hidden");
            passwordToggle.classList.add("hidden");

            // Focar o primeiro campo
            const firstInput = passwordSection.querySelector("input");
            if (firstInput) firstInput.focus();
        });
    }

    // PASSWORD VISIBILITY TOGGLE
    document.querySelectorAll("[data-password-visibility-toggle]").forEach(btn => {
        btn.addEventListener("click", () => {
            const targetSelector = btn.getAttribute("data-target");
            const input = document.getElementById(targetSelector);
            if (!input) return;

            const isHidden = input.type === "password";
            input.type = isHidden ? "text" : "password";

            const icon = btn.querySelector("i");
            if (icon) {
                icon.classList.toggle("bi-eye", isHidden);
                icon.classList.toggle("bi-eye-slash", !isHidden);
            }
        });
    });

}
