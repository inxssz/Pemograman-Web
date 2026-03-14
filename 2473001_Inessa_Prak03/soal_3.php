<!DOCTYPE html>
<html>
  <title>Form Tambah Data User</title>
  <style>
    table {
      border-collapse: collapse;
      border: 1px solid black;
      padding: 10px;
    }
  </style>

<form>
<table>
  <tr>
    <td>
      <h2>Form Tambah Data User</h2>
    </td>
  </tr>

  <tr>
    <td>Name</td>
    <td>: <input type="text" name="name"
           required
           oninvalid="this.setCustomValidity('Name is required!!!')"
           oninput="this.setCustomValidity('')">
    </td>
  </tr>

  <tr>
    <td>Address</td>
    <td>: <input type="text" name="address"
           required
           oninvalid="this.setCustomValidity('Address is required!!!')"
           oninput="this.setCustomValidity('')">
    </td>
  </tr>

  <tr>
    <td>Email</td>
    <td>: <input type="email" name="email"
           required
           oninvalid="
             if (this.validity.valueMissing) {
               this.setCustomValidity('Harap isi bidang ini.');
             } else {
               this.setCustomValidity('Sertakan \'@\' pada alamat email ini. \'' + this.value + '\' tidak memiliki \'@\'.');
             }
           "
           oninput="this.setCustomValidity('')">
/* bagian email ini buatan ai */
    </td>
  </tr>

  <tr>
    <td>Home Page</td>
    <td>: <input type="url" name="homepage"></td>
  </tr>

  <tr>
    <td>Birthday</td>
    <td>: <input type="date" name="birthday"></td>
  </tr>

  <tr>
    <td>Favorit Color</td>
    <td>: <input type="color" name="color" value="#000000"></td>
  </tr>

  <tr>
    <td>IPK</td>
    <td>: <input type="number" name="ipk" value="0">
    </td>
  </tr>

  <tr>
    <td>Phone Number</td>
    <td><input type="tel" name="phone">
  </td>

  <tr>
    <td>: align="end">
      <input type="submit" value="Add">
    </td>
  </tr>
</table>
</form>
</html>