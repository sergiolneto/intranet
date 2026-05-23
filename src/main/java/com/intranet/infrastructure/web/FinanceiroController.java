package com.intranet.infrastructure.web;

import com.intranet.application.service.FinanceiroService;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/financeiro")
public class FinanceiroController {

    private final FinanceiroService financeiroService;

    public FinanceiroController(FinanceiroService financeiroService) {
        this.financeiroService = financeiroService;
    }

    @PostMapping("/pedidos")
    public String criarPedido(@RequestParam String unidadeId, 
                              @RequestParam String item, 
                              @RequestParam Integer quantidade) {
        financeiroService.criarPedido(unidadeId, item, quantidade);
        return "Pedido criado com sucesso!";
    }
}
