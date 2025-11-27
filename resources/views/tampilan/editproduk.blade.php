<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action ="{{route('products.update', $products -> id) }}" method="POST">
    @csrf 
    @method('PUT')
        <pre>
            <label>nama</label>      :<input type = "text" name="txtnama" value="{{$products -> title }}">
            <label>deskripsi</label> :<textarea name="txtdeskripsi">{{$products -> description }}</textarea>
            <label>harga</label>     :<input type = "text" name="txtharga" value="{{$products -> price }}">
            <label>stok</label>      :<input type = "text" name="txtstok"value="{{$products -> stock }}">

            <button type="submit">update</button>  <button type="reset">Batal</button>
        </pre>
    </form>
</body>
</html>