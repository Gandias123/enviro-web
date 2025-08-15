<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ ucwords(str_replace("-"," " ,$key)) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  </head>
<body>    
  
<div class="row">
    <div class="col-12 p-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">
                    {{ ucwords(str_replace("-"," " ,$key)) }}
                </h4>
                <div class="clearfix">
                    {!! $value !!}
                </div>
            </div>
        </div>
    </div>
</div>
</body>

<html>
