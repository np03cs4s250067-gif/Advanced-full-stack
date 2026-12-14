@props(['student' => null])

<x-form-input name="name" label="Name" :value="$student?->name" />
<x-form-input name="email" type="email" label="Email" :value="$student?->email" />
<x-form-input name="phone" label="Phone" :value="$student?->phone" />
<x-form-textarea name="address" label="Address" :value="$student?->address" />
<x-form-input name="date_of_birth" type="date" label="Date of Birth" :value="$student?->date_of_birth?->format('Y-m-d')" />