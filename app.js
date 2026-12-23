'use strict';
const form = document.getElementById('editor');
const preview = document.getElementById('livePreview');
const field = (name) => form.elements.namedItem(name);

// Restore the font and layout from the database before displaying the preview.
if (window.initialDesign) {
  field('font_style').value = window.initialDesign.font;
  field('layout_style').value = window.initialDesign.layout;
}

function updatePreview() {
  document.getElementById('pName').textContent = field('full_name').value || 'Your name';
  document.getElementById('pHeadline').textContent = field('headline').value;
  document.getElementById('pContact').textContent =
    [field('phone').value, field('address').value].filter(Boolean).join('\n');
  document.getElementById('pEducation').textContent = field('education').value;
  document.getElementById('pSkills').textContent = field('skills').value;
  document.getElementById('pAbout').textContent = field('about_me').value;
  preview.style.setProperty('--accent', field('theme_color').value);
  preview.style.setProperty('--size', field('font_size').value + 'px');
  preview.style.setProperty('--font', '"' + field('font_style').value + '"');
  preview.className = 'paper ' + field('layout_style').value;
  document.getElementById('fontValue').textContent = field('font_size').value + ' px';
}
form.addEventListener('input', updatePreview);

field('photo').addEventListener('change', (event) => {
  const file = event.target.files[0];
  const img = document.getElementById('pPhoto');
  if (!file) return;
  if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 2 * 1024 * 1024) {
    alert('Choose a JPEG, PNG or WebP photo under 2 MB.');
    event.target.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = () => { img.src = reader.result; img.style.display = 'block'; };
  reader.readAsDataURL(file);
});
updatePreview();
