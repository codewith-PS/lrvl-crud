<html>
    <head>
        <title></title>
        <body>
            <h1>POST</h1>

            @if(session('success'))
            <p class="alert alert-success">
                {{session('success')}}
            </p>
            @endif

            <a href={{route('products.create')}}>Create Product</a>

            
        </body>
    </head>
</html>