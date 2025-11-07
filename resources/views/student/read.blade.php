<x-app-layout>
    <div class="max-w-6xl mx-auto py-12 px-6">
        <div class="bg-white shadow-lg rounded-2xl overflow-hidden md:flex">
            @if($quote->image)
                <div class="md:w-1/2">
                    <img src="{{ asset('storage/'.$quote->image) }}" alt="{{ $quote->title }}" class="w-full h-full object-cover rounded-l-2xl">
                </div>
            @endif

            <div class="p-6 md:w-1/2">
                <h1 class="text-2xl font-bold text-blue-700 mb-3">{{ $quote->title }}</h1>
                <p class="text-sm text-gray-500 mb-4">Sumber: {{ $quote->novel_source ?? '-' }}</p>

                <div class="text-gray-700 leading-relaxed border-t pt-4 mb-6">
                    {!! nl2br(e($quote->content)) !!}
                </div>

                <h2 class="text-lg font-semibold text-blue-600 mb-3">Pertanyaan:</h2>
                @foreach($quote->questions as $question)
                    <div class="mb-8 bg-blue-50 border-l-4 border-blue-400 p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200">
                        <p class="text-gray-800 mb-4 font-medium">{{ $question->question_text }}</p>

                        <form action="{{ route('submission.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="quote_id" value="{{ $quote->id }}">
                            
                            <textarea 
                                name="answer_text" 
                                class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 resize-none h-32" 
                                placeholder="Tulis jawabanmu dengan jelas dan lengkap..." 
                                maxlength="1000"
                                required
                            ></textarea>
                            
                            <button 
                                type="submit" 
                                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-3 rounded-xl transition-colors duration-200"
                            >
                                Kirim Jawaban
                            </button>
                        </form>
                    </div>
                @endforeach

                @if(session('success'))
                    <div class="text-green-600 font-medium mt-4">{{ session('success') }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
