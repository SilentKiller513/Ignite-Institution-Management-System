/*
 * IgniteApi — shared fetch() client for the IgnITe PHP/MySQL backend.
 *
 * The backend is served on the same origin as this frontend
 * (Apache AliasMatch ^/api/(.*)$ -> Backend/index.php), so relative
 * "/api/..." URLs work with no CORS setup, and the PHP session cookie is
 * sent/received automatically as long as fetch() uses credentials:"include".
 *
 * Routing shape: /api/<module>?action=<action>[&id=...]
 * Every mutating call is sent as POST with a JSON body (the backend route
 * files only branch on the "action" query param, not on HTTP method, so
 * POST is used uniformly for create/update/delete to keep this client simple).
 */
(function (global) {
  "use strict";

  var API_BASE = "/api";

  function buildUrl(module, action, params) {
    var url = API_BASE + "/" + module + "?action=" + encodeURIComponent(action);
    if (params) {
      Object.keys(params).forEach(function (key) {
        if (params[key] !== undefined && params[key] !== null) {
          url += "&" + encodeURIComponent(key) + "=" + encodeURIComponent(params[key]);
        }
      });
    }
    return url;
  }

  function call(module, action, opts) {
    opts = opts || {};
    var method = opts.method || "GET";
    var url = buildUrl(module, action, opts.params);

    var fetchOpts = {
      method: method,
      credentials: "include",
      headers: {}
    };

    if (opts.body !== undefined) {
      fetchOpts.headers["Content-Type"] = "application/json";
      fetchOpts.body = JSON.stringify(opts.body);
    }

    return fetch(url, fetchOpts)
      .catch(function () {
        var err = new Error("Could not reach the server. Please check your connection and try again.");
        err.network = true;
        throw err;
      })
      .then(function (res) {
        return res.json().catch(function () {
          return null;
        }).then(function (data) {
          if (!res.ok || !data || data.success === false) {
            var message = (data && data.message) || ("Request failed (HTTP " + res.status + ")");
            var err = new Error(message);
            err.status = res.status;
            err.data = data;
            throw err;
          }
          return data;
        });
      });
  }

  var Api = {
    // ---- low level -------------------------------------------------
    call: call,

    // ---- Auth --------------------------------------------------------
    auth: {
      login: function (email, password) {
        return call("auth", "login", { method: "POST", body: { email: email, password: password } });
      },
      register: function (data) {
        return call("auth", "register", { method: "POST", body: data });
      },
      createUser: function (data) {
        return call("auth", "create-user", { method: "POST", body: data });
      },
      logout: function () {
        return call("auth", "logout", { method: "POST" });
      },
      me: function () {
        return call("auth", "me");
      }
    },

    // ---- Students (Member 1) -----------------------------------------
    student: {
      list: function () { return call("student", "list"); },
      get: function (id) { return call("student", "get", { params: { id: id } }); },
      create: function (data) { return call("student", "create", { method: "POST", body: data }); },
      update: function (id, data) { return call("student", "update", { method: "POST", params: { id: id }, body: data }); },
      remove: function (id) { return call("student", "delete", { method: "POST", params: { id: id } }); },
      enrollments: function (studentId) { return call("student", "enrollments", { params: { student_id: studentId } }); },
      createEnrollment: function (data) { return call("student", "create-enrollment", { method: "POST", body: data }); }
    },

    // ---- Teachers (Member 2) ------------------------------------------
    teacher: {
      list: function () { return call("teacher", "list"); },
      get: function (id) { return call("teacher", "get", { params: { id: id } }); },
      create: function (data) { return call("teacher", "create", { method: "POST", body: data }); },
      update: function (id, data) { return call("teacher", "update", { method: "POST", params: { id: id }, body: data }); },
      remove: function (id) { return call("teacher", "delete", { method: "POST", params: { id: id } }); },
      classes: function () { return call("teacher", "classes"); }
    },

    // ---- Courses / Categories (Member 3) -------------------------------
    course: {
      categories: function () { return call("course", "categories"); },
      createCategory: function (data) { return call("course", "create-category", { method: "POST", body: data }); },
      updateCategory: function (id, data) { return call("course", "update-category", { method: "POST", params: { id: id }, body: data }); },
      removeCategory: function (id) { return call("course", "delete-category", { method: "POST", params: { id: id } }); }
    },

    // ---- Assignments (Member 4) -----------------------------------------
    assignment: {
      list: function () { return call("assignment", "list"); },
      get: function (id) { return call("assignment", "get", { params: { id: id } }); },
      create: function (data) { return call("assignment", "create", { method: "POST", body: data }); },
      update: function (id, data) { return call("assignment", "update", { method: "POST", params: { id: id }, body: data }); },
      remove: function (id) { return call("assignment", "delete", { method: "POST", params: { id: id } }); }
    },

    // ---- Fee Packages / Payments (Member 5) ------------------------------
    payment: {
      packages: function () { return call("payment", "packages"); },
      createPackage: function (data) { return call("payment", "create-package", { method: "POST", body: data }); },
      updatePackage: function (id, data) { return call("payment", "update-package", { method: "POST", params: { id: id }, body: data }); },
      removePackage: function (id) { return call("payment", "delete-package", { method: "POST", params: { id: id } }); },
      payments: function () { return call("payment", "payments"); },
      createPayment: function (data) { return call("payment", "create-payment", { method: "POST", body: data }); }
    },

    // ---- Announcements / Notifications (Member 6) ------------------------
    communication: {
      announcements: function () { return call("communication", "announcements"); },
      createAnnouncement: function (data) { return call("communication", "create-announcement", { method: "POST", body: data }); },
      updateAnnouncement: function (id, data) { return call("communication", "update-announcement", { method: "POST", params: { id: id }, body: data }); },
      removeAnnouncement: function (id) { return call("communication", "delete-announcement", { method: "POST", params: { id: id } }); },
      notifications: function () { return call("communication", "notifications"); }
    },

    // ---- shared role -> id map (roles table is seeded with exactly these 3) --
    ROLE_IDS: { Administrator: 1, Teacher: 2, Student: 3 }
  };

  global.IgniteApi = Api;

  // ---------------------------------------------------------------------
  // Generic logout interception. Every portal sidebar has its own copy of
  // a "Logout" link pointing at login.html; rather than editing every page,
  // hook any such link inside .sidebar so it ends the PHP session first.
  // ---------------------------------------------------------------------
  document.addEventListener("DOMContentLoaded", function () {
    var links = document.querySelectorAll(".sidebar a[href$=\"login.html\"]");
    links.forEach(function (link) {
      link.addEventListener("click", function (e) {
        e.preventDefault();
        var target = link.getAttribute("href");
        Api.auth.logout().catch(function () {}).then(function () {
          window.location.href = target;
        });
      });
    });
  });

  // ---------------------------------------------------------------------
  // Lightweight auth guard for pages that require a logged-in session.
  // Call IgniteApi.requireAuth(["Administrator"]) at the top of a page's
  // script to redirect to login.html when there is no valid session, or
  // when the session's role isn't in the allowed list.
  // ---------------------------------------------------------------------
  Api.requireAuth = function (allowedRoles) {
    return Api.auth.me().then(function (res) {
      var role = res.user && res.user.role_name;
      if (allowedRoles && allowedRoles.length && allowedRoles.indexOf(role) === -1) {
        window.location.href = "../login.html";
        return Promise.reject(new Error("Not authorized"));
      }
      return res.user;
    }).catch(function (err) {
      window.location.href = "../login.html";
      throw err;
    });
  };

  // Small helper used by several pages to surface an error message inline
  // instead of a blocking alert().
  Api.showError = function (el, err) {
    if (!el) { return; }
    el.textContent = (err && err.message) || "Something went wrong. Please try again.";
    el.classList.remove("d-none");
  };
})(window);
