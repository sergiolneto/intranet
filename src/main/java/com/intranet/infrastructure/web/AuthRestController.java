package com.intranet.infrastructure.web;

import com.intranet.application.service.AuthenticationService;
import com.intranet.domain.model.User;
import jakarta.servlet.http.HttpSession;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.HashMap;
import java.util.Map;

@RestController
@RequestMapping("/api/auth")
@CrossOrigin(origins = "http://localhost:3000") // Allow React to call this API
public class AuthRestController {

    private final AuthenticationService authService;

    public AuthRestController(AuthenticationService authService) {
        this.authService = authService;
    }

    @PostMapping("/login")
    public ResponseEntity<?> login(@RequestBody Map<String, String> credentials, HttpSession session) {
        String login = credentials.get("username");
        String passw = credentials.get("password");

        User user = authService.authenticate(login, passw);
        if (user != null) {
            session.setAttribute("nome", user.getRealName());
            session.setAttribute("perm", user.getIdPerm());
            session.setAttribute("uni", user.getIdUnidade());

            Map<String, Object> response = new HashMap<>();
            response.put("userName", user.getUserName());
            response.put("realName", user.getRealName());
            response.put("idPerm", user.getIdPerm());
            response.put("idUnidade", user.getIdUnidade());

            return ResponseEntity.ok(response);
        } else {
            Map<String, String> error = new HashMap<>();
            error.put("error", "Login ou senha incorretos");
            return ResponseEntity.status(HttpStatus.UNAUTHORIZED).body(error);
        }
    }

    @PostMapping("/logout")
    public ResponseEntity<?> logout(HttpSession session) {
        session.invalidate();
        return ResponseEntity.ok().build();
    }
}
