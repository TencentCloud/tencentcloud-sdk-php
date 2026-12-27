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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 分析智能体模型策略增量，V1 / V2 共用。
 *
 * @method string getExpectedRevision() 获取必填：ListAgentModels 编辑视图返回的 PolicyRevision，初始为 0。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExpectedRevision(string $ExpectedRevision) 设置必填：ListAgentModels 编辑视图返回的 PolicyRevision，初始为 0。
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDefaultModelId() 获取未传保留原默认（若本次禁用它则改为 Auto）；空串或 Auto 模型 ID 表示显式选择 Auto。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultModelId(string $DefaultModelId) 设置未传保留原默认（若本次禁用它则改为 Auto）；空串或 Auto 模型 ID 表示显式选择 Auto。
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getChanges() 获取只提交有变动的模型；未提交的模型配置不变。
 * @method void setChanges(array $Changes) 设置只提交有变动的模型；未提交的模型配置不变。
 */
class AnalysisAgentModelPolicyPatch extends AbstractModel
{
    /**
     * @var string 必填：ListAgentModels 编辑视图返回的 PolicyRevision，初始为 0。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExpectedRevision;

    /**
     * @var string 未传保留原默认（若本次禁用它则改为 Auto）；空串或 Auto 模型 ID 表示显式选择 Auto。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultModelId;

    /**
     * @var array 只提交有变动的模型；未提交的模型配置不变。
     */
    public $Changes;

    /**
     * @param string $ExpectedRevision 必填：ListAgentModels 编辑视图返回的 PolicyRevision，初始为 0。
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DefaultModelId 未传保留原默认（若本次禁用它则改为 Auto）；空串或 Auto 模型 ID 表示显式选择 Auto。
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Changes 只提交有变动的模型；未提交的模型配置不变。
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
        if (array_key_exists("ExpectedRevision",$param) and $param["ExpectedRevision"] !== null) {
            $this->ExpectedRevision = $param["ExpectedRevision"];
        }

        if (array_key_exists("DefaultModelId",$param) and $param["DefaultModelId"] !== null) {
            $this->DefaultModelId = $param["DefaultModelId"];
        }

        if (array_key_exists("Changes",$param) and $param["Changes"] !== null) {
            $this->Changes = [];
            foreach ($param["Changes"] as $key => $value){
                $obj = new AnalysisAgentModelChange();
                $obj->deserialize($value);
                array_push($this->Changes, $obj);
            }
        }
    }
}
