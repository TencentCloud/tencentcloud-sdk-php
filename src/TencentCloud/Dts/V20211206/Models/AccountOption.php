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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 账号详情
 *
 * @method string getSrcAccount() 获取<p>源端账号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSrcAccount(string $SrcAccount) 设置<p>源端账号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSrcGrants() 获取<p>源端账号对应的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSrcGrants(string $SrcGrants) 设置<p>源端账号对应的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDstAccount() 获取<p>目标端账号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDstAccount(string $DstAccount) 设置<p>目标端账号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDstGrants() 获取<p>目标端账号对应的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDstGrants(string $DstGrants) 设置<p>目标端账号对应的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class AccountOption extends AbstractModel
{
    /**
     * @var string <p>源端账号</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SrcAccount;

    /**
     * @var string <p>源端账号对应的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SrcGrants;

    /**
     * @var string <p>目标端账号</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DstAccount;

    /**
     * @var string <p>目标端账号对应的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DstGrants;

    /**
     * @param string $SrcAccount <p>源端账号</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SrcGrants <p>源端账号对应的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DstAccount <p>目标端账号</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DstGrants <p>目标端账号对应的权限</p>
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
        if (array_key_exists("SrcAccount",$param) and $param["SrcAccount"] !== null) {
            $this->SrcAccount = $param["SrcAccount"];
        }

        if (array_key_exists("SrcGrants",$param) and $param["SrcGrants"] !== null) {
            $this->SrcGrants = $param["SrcGrants"];
        }

        if (array_key_exists("DstAccount",$param) and $param["DstAccount"] !== null) {
            $this->DstAccount = $param["DstAccount"];
        }

        if (array_key_exists("DstGrants",$param) and $param["DstGrants"] !== null) {
            $this->DstGrants = $param["DstGrants"];
        }
    }
}
