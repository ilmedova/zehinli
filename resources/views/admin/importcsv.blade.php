@extends('backpack::blank')
@section('content')

        <div class="col-md-5">
            <form method="post" action="/import-from-csv" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-body row">
                        <div class="form-group col-sm-12" element="div" bp-field-wrapper="true" bp-field-name="name" bp-field-type="text">
                            <label>Delimeter:</label>
                            <i class="la la-excell-o pull-right" style="margin-top: 3px;" title="This field should be a spreadsheet file"></i>
                            <input type="text" name="delimeter" class="form-control">
                        </div>
                    </div>
                    <div class="card-body row">
                        <div class="form-group col-sm-12" element="div" bp-field-wrapper="true" bp-field-name="name" bp-field-type="file">
                            <label>CSV file:</label>
                            <i class="la la-excell-o pull-right" style="margin-top: 3px;" title="This field should be a spreadsheet file"></i>
                            <input type="file" name="file" class="form-control">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">
                    <span class="la la-save" role="presentation" aria-hidden="true"></span> &nbsp;
                    <span data-value="save_and_back">Сохранить и выйти</span>
                </button>
            </form>
        </div>

@endsection
