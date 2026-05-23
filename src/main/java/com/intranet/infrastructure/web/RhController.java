package com.intranet.infrastructure.web;

import com.intranet.application.service.RhService;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/rh")
public class RhController {

    private final RhService rhService;

    public RhController(RhService rhService) {
        this.rhService = rhService;
    }

    @PostMapping("/solicitacoes")
    public String criarSolicitacao(@RequestParam String idColaborador, 
                                   @RequestParam String tipo, 
                                   @RequestParam String dataInicio, 
                                   @RequestParam String dataFim) {
        rhService.criarSolicitacao(idColaborador, tipo, dataInicio, dataFim);
        return "Solicitação criada com sucesso!";
    }
}
