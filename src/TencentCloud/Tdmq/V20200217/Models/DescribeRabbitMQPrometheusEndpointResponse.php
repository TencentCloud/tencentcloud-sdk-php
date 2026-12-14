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
namespace TencentCloud\Tdmq\V20200217\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeRabbitMQPrometheusEndpoint返回参数结构体
 *
 * @method string getStatus() 获取<p>接入点状态。取值：CREATING（创建中）、ON（已开启）、OFF（已关闭）、CREATE_FAILURE（创建失败）</p>
 * @method void setStatus(string $Status) 设置<p>接入点状态。取值：CREATING（创建中）、ON（已开启）、OFF（已关闭）、CREATE_FAILURE（创建失败）</p>
 * @method string getErrorMessage() 获取<p>失败原因（仅 Status 为 CREATE_FAILURE 时存在）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setErrorMessage(string $ErrorMessage) 设置<p>失败原因（仅 Status 为 CREATE_FAILURE 时存在）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method PrometheusEndpointInfo getPrometheusEndpointInfo() 获取<p>接入点详情（仅 Status 为 ON 时存在）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPrometheusEndpointInfo(PrometheusEndpointInfo $PrometheusEndpointInfo) 设置<p>接入点详情（仅 Status 为 ON 时存在）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeRabbitMQPrometheusEndpointResponse extends AbstractModel
{
    /**
     * @var string <p>接入点状态。取值：CREATING（创建中）、ON（已开启）、OFF（已关闭）、CREATE_FAILURE（创建失败）</p>
     */
    public $Status;

    /**
     * @var string <p>失败原因（仅 Status 为 CREATE_FAILURE 时存在）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ErrorMessage;

    /**
     * @var PrometheusEndpointInfo <p>接入点详情（仅 Status 为 ON 时存在）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PrometheusEndpointInfo;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Status <p>接入点状态。取值：CREATING（创建中）、ON（已开启）、OFF（已关闭）、CREATE_FAILURE（创建失败）</p>
     * @param string $ErrorMessage <p>失败原因（仅 Status 为 CREATE_FAILURE 时存在）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param PrometheusEndpointInfo $PrometheusEndpointInfo <p>接入点详情（仅 Status 为 ON 时存在）</p>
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
        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("PrometheusEndpointInfo",$param) and $param["PrometheusEndpointInfo"] !== null) {
            $this->PrometheusEndpointInfo = new PrometheusEndpointInfo();
            $this->PrometheusEndpointInfo->deserialize($param["PrometheusEndpointInfo"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
