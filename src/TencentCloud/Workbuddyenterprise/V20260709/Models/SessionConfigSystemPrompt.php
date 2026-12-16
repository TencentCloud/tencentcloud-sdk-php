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
 * 会话级系统提示词调整
 *
 * @method string getMode() 获取append（默认，拼在基础 SP 之后）| replace（整体替换基础 SP）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMode(string $Mode) 设置append（默认，拼在基础 SP 之后）| replace（整体替换基础 SP）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getContent() 获取追加或替换的内容
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setContent(string $Content) 设置追加或替换的内容
注意：此字段可能返回 null，表示取不到有效值。
 */
class SessionConfigSystemPrompt extends AbstractModel
{
    /**
     * @var string append（默认，拼在基础 SP 之后）| replace（整体替换基础 SP）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Mode;

    /**
     * @var string 追加或替换的内容
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Content;

    /**
     * @param string $Mode append（默认，拼在基础 SP 之后）| replace（整体替换基础 SP）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Content 追加或替换的内容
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
        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }
    }
}
