package com.intranet.infrastructure.web;

import com.intranet.application.service.FinanceiroService;
import com.intranet.domain.model.PedidoFinanceiro;
import org.springframework.web.bind.annotation.*;

import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/financeiro")
@CrossOrigin(origins = "http://localhost:3000")
public class FinanceiroController {

    private final FinanceiroService financeiroService;

    public FinanceiroController(FinanceiroService financeiroService) {
        this.financeiroService = financeiroService;
    }

    @GetMapping("/pedidos")
    public List<PedidoFinanceiro> listarTodos() {
        return financeiroService.listarTodos();
    }

    @PostMapping("/pedidos")
    public String criarPedido(@RequestBody Map<String, Object> payload) {
        financeiroService.criarPedido(
            payload.get("unidadeId").toString(), 
            payload.get("item").toString(), 
            Integer.parseInt(payload.get("quantidade").toString()),
            payload.getOrDefault("tipo", "Geral").toString()
        );
        return "Pedido criado com sucesso!";
    }
}
