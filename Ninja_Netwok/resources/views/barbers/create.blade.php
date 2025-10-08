<x-layout>
    @vite('resources/css/app.css')
    @csrf
<form action="{{ route('barbers.store') }}" method="POST">
  <h2>Register a New Barber</h2>

  <!-- barber Name -->
  <label for="name">Barber Name:</label>
  <input 
    type="text" 
    id="name" 
    name="name" 
    value="{{ old('name') }}" 
    required
  >
    <!-- barber Job -->
  <label for="job">Barber Job:</label>
  <input 
    type="text" 
    id="job" 
    name="job" 
    value="{{ old('job') }}" 
    required
  >
    <!-- barber Age -->
  <label for="age">Barber Age:</label>
  <input 
    type="number" 
    id="age" 
    name="age" 
    value="{{ old('age') }}" 
    required
  >
    <!-- barber Barbershop -->
  <label for="barbershop_id">Barbershop:</label>
  <select id="barbershop_id" name="barbershop_id" required>
    <option value="" disabled selected>Select a barbershop</option>
    @foreach($barbershops as $barbershop)
        <option value="{{ $barbershop->id }}" {{ old('barbershop_id') == $barbershop->id ? 'selected' : '' }}>
            {{ $barbershop->Name }}
        </option>
    @endforeach
  </select>

  <button type="submit" class="btn mt-4">Register Barber</button>

  <!-- validation errors -->
  @if ($errors->any())
      <div class="alert alert-danger mt-4">
          <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
  @endif

</form>
</x-layout>
