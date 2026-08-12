@if(Session::has('error'))
    <div class="row mr-2 ml-2 " dir="rtl" id="closeItem" style="text-align: center!important;" >
            <button type="text" class="btn btn-lg btn-block text-center btn-outline-danger mb-2"
                    id="type-error">{{Session::get('error')}}
            </button>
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