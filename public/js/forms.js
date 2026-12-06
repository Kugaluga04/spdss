// Floating labels on every form (login, register, reset password, catalog, feedback).
// A box with no placeholder gets a blank one (" "), so forms.css can tell
// "empty" from "has text" with :placeholder-shown and float the label up.
document.querySelectorAll('.col-md-6 input:not([type="checkbox"]):not([type="hidden"]):not([type="submit"])').forEach(function (input) {
    if (!input.hasAttribute('placeholder')) {
        input.setAttribute('placeholder', ' ');
    }
});
