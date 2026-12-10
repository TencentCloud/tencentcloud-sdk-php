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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateInstances返回参数结构体
 *
 * @method array getInstanceIds() 获取<p>本次创建的实例ID列表，元素格式为 tdsqlnexa- 加 10 位 base36 字符，如 tdsqlnexa-fyglwl6kti。当前版本一次请求只创建一个实例，正常返回 1 个元素。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceIds(array $InstanceIds) 设置<p>本次创建的实例ID列表，元素格式为 tdsqlnexa- 加 10 位 base36 字符，如 tdsqlnexa-fyglwl6kti。当前版本一次请求只创建一个实例，正常返回 1 个元素。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFlowId() 获取<p>创建流程的异步任务ID，格式为 {InstanceId}-create-instance-{唯一后缀}，用于在流程日志中追踪本次创建；实例进度请按 InstanceId 调用 DescribeInstances 或 DescribeInstanceDetail 查询。</p>
 * @method void setFlowId(string $FlowId) 设置<p>创建流程的异步任务ID，格式为 {InstanceId}-create-instance-{唯一后缀}，用于在流程日志中追踪本次创建；实例进度请按 InstanceId 调用 DescribeInstances 或 DescribeInstanceDetail 查询。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class CreateInstancesResponse extends AbstractModel
{
    /**
     * @var array <p>本次创建的实例ID列表，元素格式为 tdsqlnexa- 加 10 位 base36 字符，如 tdsqlnexa-fyglwl6kti。当前版本一次请求只创建一个实例，正常返回 1 个元素。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceIds;

    /**
     * @var string <p>创建流程的异步任务ID，格式为 {InstanceId}-create-instance-{唯一后缀}，用于在流程日志中追踪本次创建；实例进度请按 InstanceId 调用 DescribeInstances 或 DescribeInstanceDetail 查询。</p>
     */
    public $FlowId;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $InstanceIds <p>本次创建的实例ID列表，元素格式为 tdsqlnexa- 加 10 位 base36 字符，如 tdsqlnexa-fyglwl6kti。当前版本一次请求只创建一个实例，正常返回 1 个元素。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FlowId <p>创建流程的异步任务ID，格式为 {InstanceId}-create-instance-{唯一后缀}，用于在流程日志中追踪本次创建；实例进度请按 InstanceId 调用 DescribeInstances 或 DescribeInstanceDetail 查询。</p>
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
        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("FlowId",$param) and $param["FlowId"] !== null) {
            $this->FlowId = $param["FlowId"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
