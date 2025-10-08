<x-layout> 
    @vite('resources/css/app.css')

    <h2>Barber Profile</h2>
    <h3>{{ $barber->Name }}</h3>
    <p>Job: {{ $barber->Job }}</p>
    <p>Age: {{ $barber->Age }}</p>
    <p>Works at: {{ $barber->barbershop->Name }}</p>
    <p>Location: {{ $barber->barbershop->Location }}</p>
    <p>About the Shop: {{ $barber->barbershop->Description }}</p>

    <form action="{{ route('barbers.destroy', $barber->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this barber?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete Barber</button>
    </form>
</x-layout>
