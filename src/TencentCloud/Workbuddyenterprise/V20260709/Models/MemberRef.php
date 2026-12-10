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
 * 记忆接口里的用户标识
 *
 * @method string getUserId() 获取用户 ID：云上为子账号 Uin，云下为 WB 用户 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserId(string $UserId) 设置用户 ID：云上为子账号 Uin，云下为 WB 用户 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUserIdType() 获取用户 ID 类型：TENCENTCLOUD（云上子账号 Uin）/ UID（云下 WB 用户 ID）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserIdType(string $UserIdType) 设置用户 ID 类型：TENCENTCLOUD（云上子账号 Uin）/ UID（云下 WB 用户 ID）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDisplayName() 获取展示名。仅云下 REST 返回（创建操作时快照）；云上不返回，由前端按用户 ID 反查
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDisplayName(string $DisplayName) 设置展示名。仅云下 REST 返回（创建操作时快照）；云上不返回，由前端按用户 ID 反查
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemberRef extends AbstractModel
{
    /**
     * @var string 用户 ID：云上为子账号 Uin，云下为 WB 用户 ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserId;

    /**
     * @var string 用户 ID 类型：TENCENTCLOUD（云上子账号 Uin）/ UID（云下 WB 用户 ID）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserIdType;

    /**
     * @var string 展示名。仅云下 REST 返回（创建操作时快照）；云上不返回，由前端按用户 ID 反查
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DisplayName;

    /**
     * @param string $UserId 用户 ID：云上为子账号 Uin，云下为 WB 用户 ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UserIdType 用户 ID 类型：TENCENTCLOUD（云上子账号 Uin）/ UID（云下 WB 用户 ID）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DisplayName 展示名。仅云下 REST 返回（创建操作时快照）；云上不返回，由前端按用户 ID 反查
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
        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("UserIdType",$param) and $param["UserIdType"] !== null) {
            $this->UserIdType = $param["UserIdType"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }
    }
}
