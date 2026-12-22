@if($errors->any())<div class="card" style="border-color:#fecaca"><strong>Veuillez corriger les erreurs :</strong><ul>@foreach($errors->all() as $error)<li class="error">{{ $error }}</li>@endforeach</ul></div>@endif
<label for="title">Titre</label><input id="title" name="title" value="{{ old('title', $ticket->title ?? '') }}" required maxlength="150">
<label for="description">Description</label><textarea id="description" name="description" required>{{ old('description', $ticket->description ?? '') }}</textarea>
<label for="priority">Priorité</label><select id="priority" name="priority" required>
@foreach(['low'=>'Low','normal'=>'Normal','high'=>'High'] as $value=>$label)<option value="{{ $value }}" @selected(old('priority',$ticket->priority ?? 'normal') === $value)>{{ $label }}</option>@endforeach
</select>
