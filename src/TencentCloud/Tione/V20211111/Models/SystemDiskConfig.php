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
 * 系统盘配置
 *
 * @method integer getSystemDiskType() 获取<p>系统盘类型：1-云硬盘，0-临时存储</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSystemDiskType(integer $SystemDiskType) 设置<p>系统盘类型：1-云硬盘，0-临时存储</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method CBSDisk getCBSDisk() 获取<p>云硬盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCBSDisk(CBSDisk $CBSDisk) 设置<p>云硬盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SystemDiskConfig extends AbstractModel
{
    /**
     * @var integer <p>系统盘类型：1-云硬盘，0-临时存储</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SystemDiskType;

    /**
     * @var CBSDisk <p>云硬盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CBSDisk;

    /**
     * @param integer $SystemDiskType <p>系统盘类型：1-云硬盘，0-临时存储</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param CBSDisk $CBSDisk <p>云硬盘信息</p>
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
        if (array_key_exists("SystemDiskType",$param) and $param["SystemDiskType"] !== null) {
            $this->SystemDiskType = $param["SystemDiskType"];
        }

        if (array_key_exists("CBSDisk",$param) and $param["CBSDisk"] !== null) {
            $this->CBSDisk = new CBSDisk();
            $this->CBSDisk->deserialize($param["CBSDisk"]);
        }
    }
}
