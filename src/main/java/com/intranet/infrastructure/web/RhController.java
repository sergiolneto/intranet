package com.intranet.infrastructure.web;

import com.intranet.application.service.RhService;
import com.intranet.domain.model.SolicitacaoRh;
import org.springframework.web.bind.annotation.*;

import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/rh")
@CrossOrigin(origins = "http://localhost:3000")
public class RhController {

    private final RhService rhService;

    public RhController(RhService rhService) {
        this.rhService = rhService;
    }

    @GetMapping("/solicitacoes")
    public List<SolicitacaoRh> listarTodas() {
        return rhService.listarTodas();
    }

    @PostMapping("/solicitacoes")
    public String criarSolicitacao(@RequestBody Map<String, String> payload) {
        rhService.criarSolicitacao(
            payload.get("idColaborador"), 
            payload.get("tipo"), 
            payload.get("dataInicio"), 
            payload.get("dataFim")
        );
        return "Solicitação criada com sucesso!";
    }
}
