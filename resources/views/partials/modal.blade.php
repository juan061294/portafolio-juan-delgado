<div id="contactModal" class="fixed inset-0 bg-black/80 backdrop-blur-md z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl max-w-md w-full mx-4 overflow-hidden shadow-2xl transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        <div class="bg-gradient-to-r from-sky-500 to-blue-600 px-6 py-4">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-white">Conectar conmigo</h3>
                <button id="closeModalBtn" class="text-white hover:text-gray-200 text-2xl cursor-pointer">&times;</button>
            </div>
        </div>
        <div class="p-6">
            <p class="text-slate-600 text-center mb-6">Elige el medio de contacto que prefieras</p>
            
            <a href="https://wa.me/51920076568?text=Hola%20Ing.%20Juan%2C%20he%20visto%20tu%20portafolio" target="_blank" class="flex items-center gap-4 p-4 bg-green-50 hover:bg-green-100 rounded-xl transition mb-3 group">
                <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center group-hover:scale-110 transition"><i class="fab fa-whatsapp text-white text-2xl"></i></div>
                <div class="flex-1"><p class="font-bold text-slate-800">WhatsApp</p><p class="text-sm text-slate-500">+51 920 076 568</p></div>
                <i class="fas fa-arrow-right text-slate-400 group-hover:text-green-500"></i>
            </a>
            
            <a href="#" onclick="sendEmail(); return false;" class="flex items-center gap-4 p-4 bg-sky-50 hover:bg-sky-100 rounded-xl transition mb-3 group">
                <div class="w-12 h-12 bg-sky-500 rounded-full flex items-center justify-center group-hover:scale-110 transition"><i class="fas fa-envelope text-white text-2xl"></i></div>
                <div class="flex-1"><p class="font-bold text-slate-800">Correo</p><p class="text-sm text-slate-500">jdelgadoal@cip.org.pe</p></div>
                <i class="fas fa-arrow-right text-slate-400 group-hover:text-sky-500"></i>
            </a>
            
            <a href="tel:+51920076568" class="flex items-center gap-4 p-4 bg-purple-50 hover:bg-purple-100 rounded-xl transition mb-3 group">
                <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center group-hover:scale-110 transition"><i class="fas fa-phone-alt text-white text-2xl"></i></div>
                <div class="flex-1"><p class="font-bold text-slate-800">Llamada</p><p class="text-sm text-slate-500">+51 920 076 568</p></div>
                <i class="fas fa-arrow-right text-slate-400 group-hover:text-purple-500"></i>
            </a>
            
            <a href="https://linkedin.com/in/jmdelgado0612" target="_blank" class="flex items-center gap-4 p-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition mb-3 group">
                <div class="w-12 h-12 bg-blue-700 rounded-full flex items-center justify-center group-hover:scale-110 transition"><i class="fab fa-linkedin-in text-white text-2xl"></i></div>
                <div class="flex-1"><p class="font-bold text-slate-800">LinkedIn</p><p class="text-sm text-slate-500">Perfil Profesional</p></div>
                <i class="fas fa-arrow-right text-slate-400 group-hover:text-blue-700"></i>
            </a>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById('contactModal');
    const modalContent = document.getElementById('modalContent');
    const closeModalBtn = document.getElementById('closeModalBtn');
    
    window.openContactModal = function() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    };
    
    window.closeContactModal = function() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }, 300);
    };
    
    window.sendEmail = function() {
        window.location.href = 'mailto:jdelgadoal@cip.org.pe?subject=Contacto%20desde%20Portafolio&body=Hola%20Ing.%20Juan%2C%20he%20visto%20tu%20portafolio%20y%20me%20gustar%C3%ADa%20contactarte';
        closeContactModal();
    };
    
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeContactModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeContactModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeContactModal(); });
</script>