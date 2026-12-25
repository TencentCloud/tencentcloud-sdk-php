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
 * 按量计费纳管失败的节点信息
 *
 * @method string getCVMInstanceId() 获取CVM节点ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCVMInstanceId(string $CVMInstanceId) 设置CVM节点ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFailedErrorMessage() 获取纳管失败原因
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFailedErrorMessage(string $FailedErrorMessage) 设置纳管失败原因
注意：此字段可能返回 null，表示取不到有效值。
 */
class FailedPostpaidSWInstance extends AbstractModel
{
    /**
     * @var string CVM节点ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CVMInstanceId;

    /**
     * @var string 纳管失败原因
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FailedErrorMessage;

    /**
     * @param string $CVMInstanceId CVM节点ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FailedErrorMessage 纳管失败原因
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
        if (array_key_exists("CVMInstanceId",$param) and $param["CVMInstanceId"] !== null) {
            $this->CVMInstanceId = $param["CVMInstanceId"];
        }

        if (array_key_exists("FailedErrorMessage",$param) and $param["FailedErrorMessage"] !== null) {
            $this->FailedErrorMessage = $param["FailedErrorMessage"];
        }
    }
}
