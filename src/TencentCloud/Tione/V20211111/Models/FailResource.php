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
 * 错误资源信息
 *
 * @method string getResourceId() 获取资源组节点id
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceId(string $ResourceId) 设置资源组节点id
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFailMsg() 获取失败原因
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFailMsg(string $FailMsg) 设置失败原因
注意：此字段可能返回 null，表示取不到有效值。
 */
class FailResource extends AbstractModel
{
    /**
     * @var string 资源组节点id
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceId;

    /**
     * @var string 失败原因
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FailMsg;

    /**
     * @param string $ResourceId 资源组节点id
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FailMsg 失败原因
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
        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("FailMsg",$param) and $param["FailMsg"] !== null) {
            $this->FailMsg = $param["FailMsg"];
        }
    }
}
