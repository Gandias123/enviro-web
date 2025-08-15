@include('base.partials.numbers_js')
@include('base.partials.notification_js')

<script>
    function formatNumber(number = 0) {
        var number_string = number.replace(/[^,\d]/g, '').toString(),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;

        return rupiah;
    }

    function formatCurrency(type = 'idr_number', value = 0) {
        if (type == 'idr_number') {
            result = formatNumber(value);
        } else if(type == 'idr') {
            result = 'Rp ' + formatNumber(value);
        } else {
            result = formatNumber(value);
        }

        return result;
    }

    function onFormatCurrency(this_element) {
        var value = formatCurrency('idr_number', this_element.val());
        this_element.val(value);

        var id_input_real = this_element.attr("data-id_input_real");
        var number_real = value.replace(/[^,\d]/g, '').toString();

        $("#" + id_input_real).val(number_real);
    }

    $(document).on('change', '.format-currency-number', function() {
        onFormatCurrency($(this));
    });
    $(document).on('keyup', '.format-currency-number', function() {
        onFormatCurrency($(this));
    });
</script>

<script>
    function precisionRoundJS(number, precision = 9) {
        var factor = Math.pow(10, precision);
        return Math.round(number * factor) / factor;
      }
</script>

<script>
    function readURLThumbnail(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                var id = input.dataset.id_img_thumbnail;
                $('#' + id).attr('src', e.target.result);
            };

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
