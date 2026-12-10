<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UploadSessionAttachment返回参数结构体
 *
 * @method string getArtifactId() 获取<p>会话产物 ID，随 ACP session/prompt 的 _meta[&quot;codebuddy.ai&quot;].artifactIds 下发；三种模式都会返回。</p>
 * @method void setArtifactId(string $ArtifactId) 设置<p>会话产物 ID，随 ACP session/prompt 的 _meta[&quot;codebuddy.ai&quot;].artifactIds 下发；三种模式都会返回。</p>
 * @method string getUploadUrl() 获取<p>仅登记模式返回：COS 预签名上传地址。含签名凭据，禁止写日志或持久化。前端对该地址发 PUT，body 为文件本身。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUploadUrl(string $UploadUrl) 设置<p>仅登记模式返回：COS 预签名上传地址。含签名凭据，禁止写日志或持久化。前端对该地址发 PUT，body 为文件本身。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getUploadHeaders() 获取<p>仅登记模式返回：PUT 必须原样携带的请求头。当前只含 Content-Type；Content-Length 由浏览器自动生成，其值必须等于登记时的 FileSize。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUploadHeaders(array $UploadHeaders) 设置<p>仅登记模式返回：PUT 必须原样携带的请求头。当前只含 Content-Type；Content-Length 由浏览器自动生成，其值必须等于登记时的 FileSize。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUploadExpiredTime() 获取<p>仅登记模式返回：UploadUrl 的失效时间，RFC3339 UTC，默认登记后 30 分钟。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUploadExpiredTime(string $UploadExpiredTime) 设置<p>仅登记模式返回：UploadUrl 的失效时间，RFC3339 UTC，默认登记后 30 分钟。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class UploadSessionAttachmentResponse extends AbstractModel
{
    /**
     * @var string <p>会话产物 ID，随 ACP session/prompt 的 _meta[&quot;codebuddy.ai&quot;].artifactIds 下发；三种模式都会返回。</p>
     */
    public $ArtifactId;

    /**
     * @var string <p>仅登记模式返回：COS 预签名上传地址。含签名凭据，禁止写日志或持久化。前端对该地址发 PUT，body 为文件本身。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UploadUrl;

    /**
     * @var array <p>仅登记模式返回：PUT 必须原样携带的请求头。当前只含 Content-Type；Content-Length 由浏览器自动生成，其值必须等于登记时的 FileSize。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UploadHeaders;

    /**
     * @var string <p>仅登记模式返回：UploadUrl 的失效时间，RFC3339 UTC，默认登记后 30 分钟。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UploadExpiredTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $ArtifactId <p>会话产物 ID，随 ACP session/prompt 的 _meta[&quot;codebuddy.ai&quot;].artifactIds 下发；三种模式都会返回。</p>
     * @param string $UploadUrl <p>仅登记模式返回：COS 预签名上传地址。含签名凭据，禁止写日志或持久化。前端对该地址发 PUT，body 为文件本身。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $UploadHeaders <p>仅登记模式返回：PUT 必须原样携带的请求头。当前只含 Content-Type；Content-Length 由浏览器自动生成，其值必须等于登记时的 FileSize。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UploadExpiredTime <p>仅登记模式返回：UploadUrl 的失效时间，RFC3339 UTC，默认登记后 30 分钟。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("ArtifactId",$param) and $param["ArtifactId"] !== null) {
            $this->ArtifactId = $param["ArtifactId"];
        }

        if (array_key_exists("UploadUrl",$param) and $param["UploadUrl"] !== null) {
            $this->UploadUrl = $param["UploadUrl"];
        }

        if (array_key_exists("UploadHeaders",$param) and $param["UploadHeaders"] !== null) {
            $this->UploadHeaders = [];
            foreach ($param["UploadHeaders"] as $key => $value){
                $obj = new UploadHeader();
                $obj->deserialize($value);
                array_push($this->UploadHeaders, $obj);
            }
        }

        if (array_key_exists("UploadExpiredTime",$param) and $param["UploadExpiredTime"] !== null) {
            $this->UploadExpiredTime = $param["UploadExpiredTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
