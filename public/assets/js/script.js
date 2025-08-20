// Função para fazer o texto do data-tts ser falado

function speak(text){
    if('speechSynthesis' in windows){
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'pt-BR';
        windows.SpeechSynthesis.cancel();
        windows.SpeechSynthesis.speak(utterance);
    }
}

// Seleciona todos os elementos da tela para leitura 