package com.intranet.infrastructure.web;

import com.intranet.application.service.ChamadoService;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/chamados")
public class ChamadoController {

    private final ChamadoService chamadoService;

    public ChamadoController(ChamadoService chamadoService) {
        this.chamadoService = chamadoService;
    }

    @PostMapping
    public String abrirChamado(@RequestParam String topico, 
                               @RequestParam String assunto, 
                               @RequestParam String descricao, 
                               @RequestParam String cliente) {
        chamadoService.abrirChamado(topico, assunto, descricao, cliente);
        return "Chamado criado com sucesso!";
    }
}
