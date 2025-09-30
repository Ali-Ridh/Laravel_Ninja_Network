<x-layout> 
    @vite('resources/css/app.css')

    <h2>Barber Profile</h2>
    <h3>{{ $barber->Name }}</h3>
    <p>Job: {{ $barber->Job }}</p>
    <p>Age: {{ $barber->Age }}</p>
    <p>Works at: {{ $barber->barbershop->Name }}</p>
    <p>Location: {{ $barber->barbershop->Location }}</p>
    <p>About the Shop: {{ $barber->barbershop->Description }}</p>
</x-layout>
