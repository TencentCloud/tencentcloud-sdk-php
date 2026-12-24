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
namespace TencentCloud\Ioa\V20220601\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 按版本聚合后的软件列表
 *
 * @method integer getID() 获取<p>软件列表行序号（从 0 开始递增）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setID(integer $ID) 设置<p>软件列表行序号（从 0 开始递增）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>软件名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置<p>软件名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPiracyRisk() 获取<p>盗版风险</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPiracyRisk(integer $PiracyRisk) 设置<p>盗版风险</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getOsType() 获取<p>系统平台</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOsType(integer $OsType) 设置<p>系统平台</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCorpName() 获取<p>企业名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCorpName(string $CorpName) 设置<p>企业名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getInstalledDeviceNum() 获取<p>安装设备数量(只支持32位)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstalledDeviceNum(integer $InstalledDeviceNum) 设置<p>安装设备数量(只支持32位)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPiracyInstalledDeviceNum() 获取<p>盗版安装设备数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPiracyInstalledDeviceNum(integer $PiracyInstalledDeviceNum) 设置<p>盗版安装设备数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getInstalledUserNum() 获取<p>已安装用户数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstalledUserNum(integer $InstalledUserNum) 设置<p>已安装用户数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPiracyInstalledUserNum() 获取<p>盗版软件用户数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPiracyInstalledUserNum(integer $PiracyInstalledUserNum) 设置<p>盗版软件用户数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getAuthNum() 获取<p>授权总数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAuthNum(integer $AuthNum) 设置<p>授权总数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getGenuineRate() 获取<p>正版率</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGenuineRate(float $GenuineRate) 设置<p>正版率</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getUpgradableDeviceNum() 获取<p>有新版本可升级的设备数量</p>
 * @method void setUpgradableDeviceNum(integer $UpgradableDeviceNum) 设置<p>有新版本可升级的设备数量</p>
 * @method integer getUpgradeDeviceNum() 获取<p>有新版本可升级的设备数量（下线废弃）</p>
 * @method void setUpgradeDeviceNum(integer $UpgradeDeviceNum) 设置<p>有新版本可升级的设备数量（下线废弃）</p>
 */
class AggrCategorySoftDetailRow extends AbstractModel
{
    /**
     * @var integer <p>软件列表行序号（从 0 开始递增）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ID;

    /**
     * @var string <p>软件名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var integer <p>盗版风险</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PiracyRisk;

    /**
     * @var integer <p>系统平台</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OsType;

    /**
     * @var string <p>企业名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CorpName;

    /**
     * @var integer <p>安装设备数量(只支持32位)</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstalledDeviceNum;

    /**
     * @var integer <p>盗版安装设备数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PiracyInstalledDeviceNum;

    /**
     * @var integer <p>已安装用户数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstalledUserNum;

    /**
     * @var integer <p>盗版软件用户数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PiracyInstalledUserNum;

    /**
     * @var integer <p>授权总数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AuthNum;

    /**
     * @var float <p>正版率</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GenuineRate;

    /**
     * @var integer <p>有新版本可升级的设备数量</p>
     */
    public $UpgradableDeviceNum;

    /**
     * @var integer <p>有新版本可升级的设备数量（下线废弃）</p>
     */
    public $UpgradeDeviceNum;

    /**
     * @param integer $ID <p>软件列表行序号（从 0 开始递增）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>软件名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PiracyRisk <p>盗版风险</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $OsType <p>系统平台</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CorpName <p>企业名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $InstalledDeviceNum <p>安装设备数量(只支持32位)</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PiracyInstalledDeviceNum <p>盗版安装设备数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $InstalledUserNum <p>已安装用户数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PiracyInstalledUserNum <p>盗版软件用户数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $AuthNum <p>授权总数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $GenuineRate <p>正版率</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $UpgradableDeviceNum <p>有新版本可升级的设备数量</p>
     * @param integer $UpgradeDeviceNum <p>有新版本可升级的设备数量（下线废弃）</p>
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("PiracyRisk",$param) and $param["PiracyRisk"] !== null) {
            $this->PiracyRisk = $param["PiracyRisk"];
        }

        if (array_key_exists("OsType",$param) and $param["OsType"] !== null) {
            $this->OsType = $param["OsType"];
        }

        if (array_key_exists("CorpName",$param) and $param["CorpName"] !== null) {
            $this->CorpName = $param["CorpName"];
        }

        if (array_key_exists("InstalledDeviceNum",$param) and $param["InstalledDeviceNum"] !== null) {
            $this->InstalledDeviceNum = $param["InstalledDeviceNum"];
        }

        if (array_key_exists("PiracyInstalledDeviceNum",$param) and $param["PiracyInstalledDeviceNum"] !== null) {
            $this->PiracyInstalledDeviceNum = $param["PiracyInstalledDeviceNum"];
        }

        if (array_key_exists("InstalledUserNum",$param) and $param["InstalledUserNum"] !== null) {
            $this->InstalledUserNum = $param["InstalledUserNum"];
        }

        if (array_key_exists("PiracyInstalledUserNum",$param) and $param["PiracyInstalledUserNum"] !== null) {
            $this->PiracyInstalledUserNum = $param["PiracyInstalledUserNum"];
        }

        if (array_key_exists("AuthNum",$param) and $param["AuthNum"] !== null) {
            $this->AuthNum = $param["AuthNum"];
        }

        if (array_key_exists("GenuineRate",$param) and $param["GenuineRate"] !== null) {
            $this->GenuineRate = $param["GenuineRate"];
        }

        if (array_key_exists("UpgradableDeviceNum",$param) and $param["UpgradableDeviceNum"] !== null) {
            $this->UpgradableDeviceNum = $param["UpgradableDeviceNum"];
        }

        if (array_key_exists("UpgradeDeviceNum",$param) and $param["UpgradeDeviceNum"] !== null) {
            $this->UpgradeDeviceNum = $param["UpgradeDeviceNum"];
        }
    }
}
