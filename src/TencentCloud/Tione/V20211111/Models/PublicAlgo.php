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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * PublicAlgo
 *
 * @method string getGroupName() 获取Llama3 系列模型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGroupName(string $GroupName) 设置Llama3 系列模型
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPublicAlgoVersionId() 获取llama_3_8b_chat-v1
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublicAlgoVersionId(string $PublicAlgoVersionId) 设置llama_3_8b_chat-v1
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getVersion() 获取v1
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVersion(string $Version) 设置v1
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPublicAlgoGroupId() 获取llama_3_8b_chat
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublicAlgoGroupId(string $PublicAlgoGroupId) 设置llama_3_8b_chat
注意：此字段可能返回 null，表示取不到有效值。
 */
class PublicAlgo extends AbstractModel
{
    /**
     * @var string Llama3 系列模型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GroupName;

    /**
     * @var string llama_3_8b_chat-v1
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublicAlgoVersionId;

    /**
     * @var string v1
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Version;

    /**
     * @var string llama_3_8b_chat
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublicAlgoGroupId;

    /**
     * @param string $GroupName Llama3 系列模型
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PublicAlgoVersionId llama_3_8b_chat-v1
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Version v1
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PublicAlgoGroupId llama_3_8b_chat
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
        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("PublicAlgoVersionId",$param) and $param["PublicAlgoVersionId"] !== null) {
            $this->PublicAlgoVersionId = $param["PublicAlgoVersionId"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("PublicAlgoGroupId",$param) and $param["PublicAlgoGroupId"] !== null) {
            $this->PublicAlgoGroupId = $param["PublicAlgoGroupId"];
        }
    }
}
