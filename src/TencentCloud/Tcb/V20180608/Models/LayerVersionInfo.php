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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 同[LayerVersionInfo](https://document.capi.woa.com/document/product/583/17244#LayerVersionInfo)
 *
 * @method array getCompatibleRuntimes() 获取<p>适用的运行时列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCompatibleRuntimes(array $CompatibleRuntimes) 设置<p>适用的运行时列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAddTime() 获取<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAddTime(string $AddTime) 设置<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDescription() 获取<p>版本描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDescription(string $Description) 设置<p>版本描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLicenseInfo() 获取<p>许可证信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLicenseInfo(string $LicenseInfo) 设置<p>许可证信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getLayerVersion() 获取<p>版本号（整数）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLayerVersion(integer $LayerVersion) 设置<p>版本号（整数）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLayerName() 获取<p>层名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLayerName(string $LayerName) 设置<p>层名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>状态（如 &quot;Active&quot;）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>状态（如 &quot;Active&quot;）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStamp() 获取<p>Stamp 字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStamp(string $Stamp) 设置<p>Stamp 字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTags() 获取<p>标签列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTags(array $Tags) 设置<p>标签列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class LayerVersionInfo extends AbstractModel
{
    /**
     * @var array <p>适用的运行时列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CompatibleRuntimes;

    /**
     * @var string <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AddTime;

    /**
     * @var string <p>版本描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Description;

    /**
     * @var string <p>许可证信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LicenseInfo;

    /**
     * @var integer <p>版本号（整数）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LayerVersion;

    /**
     * @var string <p>层名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LayerName;

    /**
     * @var string <p>状态（如 &quot;Active&quot;）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var string <p>Stamp 字段</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Stamp;

    /**
     * @var array <p>标签列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Tags;

    /**
     * @param array $CompatibleRuntimes <p>适用的运行时列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AddTime <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Description <p>版本描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LicenseInfo <p>许可证信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $LayerVersion <p>版本号（整数）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LayerName <p>层名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>状态（如 &quot;Active&quot;）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Stamp <p>Stamp 字段</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Tags <p>标签列表</p>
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
        if (array_key_exists("CompatibleRuntimes",$param) and $param["CompatibleRuntimes"] !== null) {
            $this->CompatibleRuntimes = $param["CompatibleRuntimes"];
        }

        if (array_key_exists("AddTime",$param) and $param["AddTime"] !== null) {
            $this->AddTime = $param["AddTime"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("LicenseInfo",$param) and $param["LicenseInfo"] !== null) {
            $this->LicenseInfo = $param["LicenseInfo"];
        }

        if (array_key_exists("LayerVersion",$param) and $param["LayerVersion"] !== null) {
            $this->LayerVersion = $param["LayerVersion"];
        }

        if (array_key_exists("LayerName",$param) and $param["LayerName"] !== null) {
            $this->LayerName = $param["LayerName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Stamp",$param) and $param["Stamp"] !== null) {
            $this->Stamp = $param["Stamp"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
