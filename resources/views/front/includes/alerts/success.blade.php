@if(Session::has('success'))
    <div class="row" dir="rtl" id="closeItem" style="text-align: center!important;">
        <div class="alert" style="text-align: center!important;">
            <button type="text" class="btn btn-lg btn-block text-center btn-outline-success mb-2"
                    id="type-error">{{Session::get('success')}}
            </button>
        </div>
    </div>
@endif
<script>
    $(document).ready(function () {
        // $('#closeItem').style.textAlign="center";

            window.setTimeout(function () {
                $("#closeItem").remove();
            }, 5000);
    });
</script>