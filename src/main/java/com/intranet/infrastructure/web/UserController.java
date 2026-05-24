package com.intranet.infrastructure.web;

import com.intranet.domain.model.User;
import com.intranet.infrastructure.repository.UserRepository;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/users")
@CrossOrigin(origins = "http://localhost:3000")
public class UserController {

    private final UserRepository userRepository;

    public UserController(UserRepository userRepository) {
        this.userRepository = userRepository;
    }

    @GetMapping
    public List<User> listUsers() {
        return userRepository.findAll();
    }

    @PostMapping
    public ResponseEntity<?> createUser(@RequestBody Map<String, Object> payload) {
        try {
            System.out.println(">>> Recebendo requisição de criação de usuário: " + payload);
            
            User user = new User();
            user.setUserName(payload.get("userName").toString());
            user.setPassword(payload.get("password").toString());
            user.setRealName(payload.get("realName").toString());
            
            // Safe parsing for numeric values
            user.setIdUnidade(Integer.parseInt(payload.get("idUnidade").toString()));
            user.setIdPerm(Integer.parseInt(payload.get("idPerm").toString()));
            user.setAtivo(true);

            userRepository.save(user);
            System.out.println(">>> Usuário salvo com sucesso: " + user.getUserName());
            return ResponseEntity.ok("Usuário criado com sucesso!");
            
        } catch (Exception e) {
            System.err.println(">>> ERRO ao criar usuário: " + e.getMessage());
            e.printStackTrace();
            return ResponseEntity.badRequest().body("Erro ao cadastrar usuário: " + e.getMessage());
        }
    }
}
