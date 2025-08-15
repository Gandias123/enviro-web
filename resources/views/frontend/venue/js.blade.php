@push('css')
<style>
    .cards {
      /* border: 2px solid #ccc;
      padding: 10px;
      margin: 10px; */
      cursor: pointer;
    }
    .selected {
      background-color: #803300;
      border: 1px solid #803300;
    }
</style>
@endpush

@section('scripts')

<script>
    const thumbnailContainer = document.querySelector('.thumbnail-container1');
    let isMouseDown = false;
    let startX, scrollLeft;

    thumbnailContainer.addEventListener('mousedown', (e) => {
        isMouseDown = true;
        startX = e.pageX - thumbnailContainer.offsetLeft;
        scrollLeft = thumbnailContainer.scrollLeft;
    });

    thumbnailContainer.addEventListener('mouseleave', () => {
        isMouseDown = false;
    });

    thumbnailContainer.addEventListener('mouseup', () => {
        isMouseDown = false;
    });

    thumbnailContainer.addEventListener('mousemove', (e) => {
        if (!isMouseDown) return;
        e.preventDefault();
        const x = e.pageX - thumbnailContainer.offsetLeft;
        const walk = (x - startX) * 3;
        thumbnailContainer.scrollLeft = scrollLeft - walk;
    });

    // Touch events for mobile
    thumbnailContainer.addEventListener('touchstart', (e) => {
        isMouseDown = true;
        startX = e.touches[0].pageX - thumbnailContainer.offsetLeft;
        scrollLeft = thumbnailContainer.scrollLeft;
    });

    thumbnailContainer.addEventListener('touchend', () => {
        isMouseDown = false;
    });

    thumbnailContainer.addEventListener('touchmove', (e) => {
        if (!isMouseDown) return;
        e.preventDefault();
        const x = e.touches[0].pageX - thumbnailContainer.offsetLeft;
        const walk = (x - startX) * 3;
        thumbnailContainer.scrollLeft = scrollLeft - walk;
    });
</script>


<script>
    const mainImage = document.querySelector('.main-image1 img');
    const thumbnailItems = document.querySelectorAll('.thumbnail-item1 img');

    thumbnailItems.forEach(item => {
        item.addEventListener('click', () => {
        const thumbnailSrc = item.getAttribute('src');
        mainImage.setAttribute('src', thumbnailSrc);
        });
    });
</script>

<script>
    function formatRupiah(number) {
        return `Rp ${number.toFixed(0).replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.")}`;
    }
</script>

<script>
    let selectedCard = null;
    let selectedWeekday = null;
    let selectedVenue = null;

    function toggleSelection(cardNumber, weekday, date) {
        const selected_onload = document.getElementById('selected_onload');
        if (selected_onload != null) {
            selected_onload.classList.remove('selected');
        }

        var venue_id = $('#venue_id').val();
        if (venue_id == '') {
            Swal.fire('Informasi', 'silahkan pilih venue terlebih dahulu.', 'error');
            return;
        }

        if (selectedCard === cardNumber) {
            deselectCard(cardNumber, weekday, venue_id);
        } else {
            selectCard(cardNumber, weekday, venue_id, date);
        }
        execSelectedCard();
    }

    function selectCard(cardNumber, weekday, venue_id, date) {
        if (selectedCard !== null) {
            deselectCard(selectedCard, weekday, venue_id);
        }
        selectedCard = cardNumber;
        selectedWeekday = weekday;
        selectedVenue = venue_id
        updateCardSelection(cardNumber);
        showSchedule(selectedCard, selectedWeekday, selectedVenue, date);
    }

    function deselectCard(cardNumber, weekday, venue_id) {
        selectedCard = null;
        selectedWeekday = null;
        selectedVenue = null;
        document.getElementById('schedule-container').innerHTML = '';
        updateCardSelection(cardNumber);
    }

    function updateCardSelection(cardNumber) {
        const cardElement = document.querySelector(`.cards:nth-child(${cardNumber})`);
        cardElement.classList.toggle('selected');
    }

    function execSelectedCard() {
    }

    function showSchedule(selectedCard, selectedWeekday, selectedVenue, date) {
        const scheduleContainer = document.getElementById('schedule-container');
        scheduleContainer.innerHTML = '';

        const selectedDateAvailableHours = getAvailableHoursForDate(selectedWeekday, selectedVenue, date);
    }

    // Fungsi sederhana untuk mendapatkan jam yang tersedia (gantilah dengan cara sesuai implementasi Anda)
    function getAvailableHoursForDate(selectedWeekday, selectedVenue, date) {
        // Contoh data jam yang tersedia untuk tanggal tertentu
        const availableHours = [];

        var data = {
            'venue_id': selectedVenue,
            'weekday': selectedWeekday,
            'date': date
        }

        $.ajax({
            url: "{{ route('getSchedule') }}",
            data: data,
            type: 'GET',
            enctype: "multipart/form-data",
            headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
            success: function(result) {
                availableHours.push(...result);
                generateSchedule(availableHours);
            }
        });
    }

    function generateSchedule(availableHours)
    {
        console.log(availableHours);
        const scheduleContainer = document.getElementById('schedule-container');
        availableHours.forEach(hour => {
            const scheduleElement = document.createElement('div');
            scheduleElement.classList.add('schedule');
            if (hour.status == 'booked') {
                scheduleElement.innerHTML = `
                <span class="hour-schedule" style="color: gray">${hour.time_begin_formatted} - ${hour.time_end_formatted}</span><br>
                <span class="price-schedule" style="color: gray">${formatRupiah(hour.price)}</span>
            `;
            }else{
                scheduleElement.innerHTML = `
                    <span class="hour-schedule">${hour.time_begin_formatted} - ${hour.time_end_formatted}</span><br>
                    <span class="price-schedule">${formatRupiah(hour.price)}</span>
                `;
            }
            scheduleContainer.appendChild(scheduleElement);
        });
    }

    $(document).ready(function () {
        // fungsi untuk generate jadwal ketika ada tanggal terpilih
        const element = document.querySelector('.days.cards.selected');
        const venue_id = $('#venue_id').val();
        if (element) {
            const clickHandler = element.getAttribute('onclick');
            if (clickHandler) {
                    const matches = clickHandler.match(/toggleSelection\((.*?)\)/);
                    if (matches && matches.length > 1) {
                        const toggleSelectionValue = matches[1];

                        var values = toggleSelectionValue.split(', ');

                        var selected_venue = venue_id;
                        var selectedWeekday = parseInt(values[1]);    
                        var date = parseInt(values[2]);    

                        getAvailableHoursForDate(selectedWeekday, selected_venue, date);
                    }
                }
        }

        // Panggil fungsi saat tanggal diubah
        $('#date_booking').change(function() {
            const selectedDate = new Date($(this).val());
            // updateDateList(selectedDate);

            var data = $(this).serialize();
            var url = "{{ url('detail') }}" + '/' + '{{$detail->slug}}' + '?' + data;
            console.log(url);
            $.ajax({
                url: url,
                data: data,
                type: 'GET',
                enctype: "multipart/form-data",
                headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                         },
                success: function(data) {
                    window.location.href = url;
                }
            });
        });
    });
</script>

@endsection
