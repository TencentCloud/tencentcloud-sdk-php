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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 站点下单个 Agent 项目的调用明细
 *
 * @method string getProjectId() 获取<p>项目 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectId(string $ProjectId) 设置<p>项目 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProjectName() 获取<p>项目名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectName(string $ProjectName) 设置<p>项目名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getAgentCall() 获取<p>Agent 调用次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentCall(integer $AgentCall) 设置<p>Agent 调用次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getModelCall() 获取<p>模型调用次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelCall(integer $ModelCall) 设置<p>模型调用次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class AgentZoneProjectMetric extends AbstractModel
{
    /**
     * @var string <p>项目 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectId;

    /**
     * @var string <p>项目名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectName;

    /**
     * @var integer <p>Agent 调用次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentCall;

    /**
     * @var integer <p>模型调用次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModelCall;

    /**
     * @param string $ProjectId <p>项目 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProjectName <p>项目名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $AgentCall <p>Agent 调用次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ModelCall <p>模型调用次数</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("ProjectName",$param) and $param["ProjectName"] !== null) {
            $this->ProjectName = $param["ProjectName"];
        }

        if (array_key_exists("AgentCall",$param) and $param["AgentCall"] !== null) {
            $this->AgentCall = $param["AgentCall"];
        }

        if (array_key_exists("ModelCall",$param) and $param["ModelCall"] !== null) {
            $this->ModelCall = $param["ModelCall"];
        }
    }
}
