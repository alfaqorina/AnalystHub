<form action="{{ route('quiz.submit') }}" method="POST">
    @csrf
    <input type="hidden" name="id_kuis" value="{{ $id_kuis }}">
    
    @forelse($soal as $index => $s)
        <div class="mb-4 p-3 border rounded">
            <p class="fw-bold mb-2">{{ $index+1 }}. {{ $s->pertanyaan }}</p>
            @if($s->gambar)
                <img src="{{ asset('storage/'.$s->gambar) }}" class="img-fluid mb-2" style="max-height: 200px">
            @endif

            @if($s->tipe == 'pg')
                @foreach(['a','b','c','d', 'e'] as $opt)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jawaban[{{ $s->id_soal }}]" value="{{ $opt }}" required>
                        <label class="form-check-label">{{ strtoupper($opt) }}. {{ $s->{'opsi_'.$opt} }}</label>
                    </div>
                @endforeach
            @else
                <textarea name="jawaban[{{ $s->id_soal }}]" class="form-control" placeholder="Tulis jawabanmu..." required></textarea>
            @endif
        </div>
    @empty
        <div class="text-center py-4">Soal belum tersedia untuk kuis ini.</div>
    @endforelse

    @if($soal->isNotEmpty())
        <button type="submit" class="btn btn-primary w-100 rounded-pill">Kirim Jawaban</button>
    @endif
</form>