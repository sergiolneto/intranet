package com.intranet.infrastructure.web;

import com.intranet.application.service.RegistroPontoService;
import com.intranet.domain.model.RegistroPonto;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/ponto")
@CrossOrigin(origins = "http://localhost:3000")
public class RegistroPontoController {

    private final RegistroPontoService pontoService;

    public RegistroPontoController(RegistroPontoService pontoService) {
        this.pontoService = pontoService;
    }

    @PostMapping("/registrar")
    public ResponseEntity<?> registrar(@RequestBody Map<String, String> payload) {
        try {
            String userName = payload.get("userName");
            String realName = payload.get("realName");
            String tipo = payload.get("tipo"); // ENTRADA or SAIDA

            RegistroPonto registro = pontoService.registrarPonto(userName, realName, tipo);
            return ResponseEntity.ok(registro);
        } catch (Exception e) {
            return ResponseEntity.badRequest().body("Erro ao registrar ponto: " + e.getMessage());
        }
    }

    @GetMapping("/meus-registros/{userName}")
    public List<RegistroPonto> listarMeusRegistros(@PathVariable String userName) {
        return pontoService.listarMeusRegistros(userName);
    }

    @GetMapping("/todos")
    public List<RegistroPonto> listarTodos() {
        return pontoService.listarTodos();
    }
}
