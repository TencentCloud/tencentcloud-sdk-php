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
 * 系统盘信息
 *
 * @method integer getDiskSize() 获取云硬盘大小
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDiskSize(integer $DiskSize) 设置云硬盘大小
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDiskType() 获取云硬盘类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDiskType(string $DiskType) 设置云硬盘类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDiskId() 获取云硬盘ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDiskId(string $DiskId) 设置云硬盘ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCdcId() 获取所属的独享集群ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCdcId(string $CdcId) 设置所属的独享集群ID
注意：此字段可能返回 null，表示取不到有效值。
 */
class SystemDisk extends AbstractModel
{
    /**
     * @var integer 云硬盘大小
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DiskSize;

    /**
     * @var string 云硬盘类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DiskType;

    /**
     * @var string 云硬盘ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DiskId;

    /**
     * @var string 所属的独享集群ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CdcId;

    /**
     * @param integer $DiskSize 云硬盘大小
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DiskType 云硬盘类型
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DiskId 云硬盘ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CdcId 所属的独享集群ID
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
        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("DiskType",$param) and $param["DiskType"] !== null) {
            $this->DiskType = $param["DiskType"];
        }

        if (array_key_exists("DiskId",$param) and $param["DiskId"] !== null) {
            $this->DiskId = $param["DiskId"];
        }

        if (array_key_exists("CdcId",$param) and $param["CdcId"] !== null) {
            $this->CdcId = $param["CdcId"];
        }
    }
}
