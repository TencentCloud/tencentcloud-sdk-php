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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Blob 存储容量快照点
 *
 * @method string getSnapshotTime() 获取<p>快照时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSnapshotTime(string $SnapshotTime) 设置<p>快照时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTotalSizeBytes() 获取<p>存储总大小（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTotalSizeBytes(integer $TotalSizeBytes) 设置<p>存储总大小（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getObjectCount() 获取<p>对象总数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setObjectCount(integer $ObjectCount) 设置<p>对象总数</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class BlobStoragePoint extends AbstractModel
{
    /**
     * @var string <p>快照时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SnapshotTime;

    /**
     * @var integer <p>存储总大小（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TotalSizeBytes;

    /**
     * @var integer <p>对象总数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ObjectCount;

    /**
     * @param string $SnapshotTime <p>快照时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TotalSizeBytes <p>存储总大小（字节）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ObjectCount <p>对象总数</p>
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
        if (array_key_exists("SnapshotTime",$param) and $param["SnapshotTime"] !== null) {
            $this->SnapshotTime = $param["SnapshotTime"];
        }

        if (array_key_exists("TotalSizeBytes",$param) and $param["TotalSizeBytes"] !== null) {
            $this->TotalSizeBytes = $param["TotalSizeBytes"];
        }

        if (array_key_exists("ObjectCount",$param) and $param["ObjectCount"] !== null) {
            $this->ObjectCount = $param["ObjectCount"];
        }
    }
}
