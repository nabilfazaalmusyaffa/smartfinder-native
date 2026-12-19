/* SmartFinder - skrip halaman komunitas */
function toggleFields(cat) {
            document.getElementById('fieldAttachment').style.display = (cat === 'materi') ? 'block' : 'none';
            document.getElementById('fieldSchedule').style.display = (cat === 'study_group') ? 'block' : 'none';
            document.getElementById('fieldEventDate').style.display = (cat === 'event') ? 'block' : 'none';
        }
