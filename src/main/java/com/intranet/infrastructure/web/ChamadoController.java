package com.intranet.infrastructure.web;

import com.intranet.application.service.ChamadoService;
import com.intranet.domain.model.Chamado;
import org.springframework.web.bind.annotation.*;

import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/chamados")
@CrossOrigin(origins = "http://localhost:3000")
public class ChamadoController {

    private final ChamadoService chamadoService;

    public ChamadoController(ChamadoService chamadoService) {
        this.chamadoService = chamadoService;
    }

    @GetMapping
    public List<Chamado> listarTodos() {
        return chamadoService.listarTodos();
    }

    @PostMapping
    public String abrirChamado(@RequestBody Map<String, String> payload) {
        chamadoService.abrirChamado(
            payload.get("topico"), 
            payload.get("assunto"), 
            payload.get("descricao"), 
            payload.get("cliente")
        );
        return "Chamado criado com sucesso!";
    }

    @PutMapping("/{id}/assumir")
    public String assumirChamado(@PathVariable String id, @RequestParam String tecnico) {
        chamadoService.assumirChamado(id, tecnico);
        return "Chamado assumido!";
    }

    @PutMapping("/{id}/encerrar")
    public String encerrarChamado(@PathVariable String id, @RequestBody Map<String, String> payload) {
        chamadoService.encerrarChamado(id, payload.get("resolucao"));
        return "Chamado encerrado!";
    }
}
