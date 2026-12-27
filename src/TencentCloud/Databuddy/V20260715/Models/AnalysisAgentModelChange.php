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
 * 分析智能体单个真实模型的变更。ModelId 去掉 custom-local: 前缀后不得重复。
 *
 * @method string getModelId() 获取当前编辑者目录中的完整模型 ID，不能是 Auto。
 * @method void setModelId(string $ModelId) 设置当前编辑者目录中的完整模型 ID，不能是 Auto。
 * @method boolean getEnabled() 获取未传保留原状态；允许禁用全部真实模型。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnabled(boolean $Enabled) 设置未传保留原状态；允许禁用全部真实模型。
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDefaultEffort() 获取未传保留原覆盖；空串清除覆盖；非空须为模型支持的强度档位。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultEffort(string $DefaultEffort) 设置未传保留原覆盖；空串清除覆盖；非空须为模型支持的强度档位。
注意：此字段可能返回 null，表示取不到有效值。
 */
class AnalysisAgentModelChange extends AbstractModel
{
    /**
     * @var string 当前编辑者目录中的完整模型 ID，不能是 Auto。
     */
    public $ModelId;

    /**
     * @var boolean 未传保留原状态；允许禁用全部真实模型。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Enabled;

    /**
     * @var string 未传保留原覆盖；空串清除覆盖；非空须为模型支持的强度档位。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultEffort;

    /**
     * @param string $ModelId 当前编辑者目录中的完整模型 ID，不能是 Auto。
     * @param boolean $Enabled 未传保留原状态；允许禁用全部真实模型。
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DefaultEffort 未传保留原覆盖；空串清除覆盖；非空须为模型支持的强度档位。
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
        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("DefaultEffort",$param) and $param["DefaultEffort"] !== null) {
            $this->DefaultEffort = $param["DefaultEffort"];
        }
    }
}
