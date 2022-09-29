@extends('backpack::blank')
@section('content')
<form method="post" action="/import-from-excell" method="post" enctype="multipart/form-data">

    <div data-init-function="bpFieldInitUploadElement" data-field-name="type" class="form-group col-sm-12" element="div" bp-field-wrapper="true" bp-field-name="type" bp-field-type="upload" data-initialized="true">
        <label>Type</label>
        <div class="backstrap-file ">
        <input type="file" name="type" value="" class="file_input backstrap-file-input">
        <label class="backstrap-file-label" for="customFile"></label>
    </div>
    <button type="submit">Submit</button>

</form>
    <form >
        @csrf
        Choose file excell: <br> <input type="file" name="file">

    </form>
@endsection
