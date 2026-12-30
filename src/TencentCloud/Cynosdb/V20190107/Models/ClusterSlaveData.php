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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 集群从可用区信息
 *
 * @method string getOldMasterZone() 获取<p>旧主可用区</p>
 * @method void setOldMasterZone(string $OldMasterZone) 设置<p>旧主可用区</p>
 * @method array getOldSlaveZone() 获取<p>旧从可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOldSlaveZone(array $OldSlaveZone) 设置<p>旧从可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getNewMasterZone() 获取<p>新主可用区</p>
 * @method void setNewMasterZone(string $NewMasterZone) 设置<p>新主可用区</p>
 * @method array getNewSlaveZone() 获取<p>新从可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNewSlaveZone(array $NewSlaveZone) 设置<p>新从可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getNewSlaveZoneAttr() 获取<p>新从可用区属性</p>
 * @method void setNewSlaveZoneAttr(array $NewSlaveZoneAttr) 设置<p>新从可用区属性</p>
 * @method array getOldSlaveZoneAttr() 获取<p>旧可用区属性</p>
 * @method void setOldSlaveZoneAttr(array $OldSlaveZoneAttr) 设置<p>旧可用区属性</p>
 */
class ClusterSlaveData extends AbstractModel
{
    /**
     * @var string <p>旧主可用区</p>
     */
    public $OldMasterZone;

    /**
     * @var array <p>旧从可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OldSlaveZone;

    /**
     * @var string <p>新主可用区</p>
     */
    public $NewMasterZone;

    /**
     * @var array <p>新从可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NewSlaveZone;

    /**
     * @var array <p>新从可用区属性</p>
     */
    public $NewSlaveZoneAttr;

    /**
     * @var array <p>旧可用区属性</p>
     */
    public $OldSlaveZoneAttr;

    /**
     * @param string $OldMasterZone <p>旧主可用区</p>
     * @param array $OldSlaveZone <p>旧从可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $NewMasterZone <p>新主可用区</p>
     * @param array $NewSlaveZone <p>新从可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $NewSlaveZoneAttr <p>新从可用区属性</p>
     * @param array $OldSlaveZoneAttr <p>旧可用区属性</p>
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
        if (array_key_exists("OldMasterZone",$param) and $param["OldMasterZone"] !== null) {
            $this->OldMasterZone = $param["OldMasterZone"];
        }

        if (array_key_exists("OldSlaveZone",$param) and $param["OldSlaveZone"] !== null) {
            $this->OldSlaveZone = $param["OldSlaveZone"];
        }

        if (array_key_exists("NewMasterZone",$param) and $param["NewMasterZone"] !== null) {
            $this->NewMasterZone = $param["NewMasterZone"];
        }

        if (array_key_exists("NewSlaveZone",$param) and $param["NewSlaveZone"] !== null) {
            $this->NewSlaveZone = $param["NewSlaveZone"];
        }

        if (array_key_exists("NewSlaveZoneAttr",$param) and $param["NewSlaveZoneAttr"] !== null) {
            $this->NewSlaveZoneAttr = [];
            foreach ($param["NewSlaveZoneAttr"] as $key => $value){
                $obj = new SlaveZoneAttrItem();
                $obj->deserialize($value);
                array_push($this->NewSlaveZoneAttr, $obj);
            }
        }

        if (array_key_exists("OldSlaveZoneAttr",$param) and $param["OldSlaveZoneAttr"] !== null) {
            $this->OldSlaveZoneAttr = [];
            foreach ($param["OldSlaveZoneAttr"] as $key => $value){
                $obj = new SlaveZoneAttrItem();
                $obj->deserialize($value);
                array_push($this->OldSlaveZoneAttr, $obj);
            }
        }
    }
}
