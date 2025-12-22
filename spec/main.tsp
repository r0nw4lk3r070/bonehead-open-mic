import "@typespec/http";
import "@typespec/rest";
import "@typespec/openapi3";

import "./responses/index.tsp";
import "./payloads/index.tsp";
import "./models/index.tsp";

import "./vendors.tsp";

using TypeSpec.Http;
using TypeSpec.Rest;

@service(#{
  title: "Bone Framework API",
})
@server("/api", "API")

@useAuth(
  OAuth2Auth<[{
   type: OAuth2FlowType.clientCredentials;
   tokenUrl: "/oauth2/token";
   refreshUrl: "/oauth2/refresh";
   scopes: ["basic"];
 }]>
)
namespace Application;

// add routes here!


@tag("Venues")
@useAuth(BearerAuth)
@route("/venues")
interface VenueOps {
  @get list(...PaginatedRequest): PaginatedResponse<Venue>;
  @post post(@body VenueBody: Venue): CreatedResponse<Venue>;
  @route("{id}}")
  @get get(@path id: string): RecordResponse<Venue>;
  @patch update(
    @path id: string,
    @body VenueBody: Venue,
  ): UpdatedResponse<Venue>;
  @delete delete(@path id: string): DeletedResponse;
}

@tag("OpenMics")
@useAuth(BearerAuth)
@route("/open-mics")
interface OpenMicOps {
  @get list(...PaginatedRequest): PaginatedResponse<OpenMic>;
  @post post(@body OpenMicBody: OpenMic): CreatedResponse<OpenMic>;
  @route("{id}}")
  @get get(@path id: string): RecordResponse<OpenMic>;
  @patch update(
    @path id: string,
    @body OpenMicBody: OpenMic,
  ): UpdatedResponse<OpenMic>;
  @delete delete(@path id: string): DeletedResponse;
}
