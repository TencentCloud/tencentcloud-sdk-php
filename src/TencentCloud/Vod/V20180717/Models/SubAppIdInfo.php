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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 子应用信息。
 *
 * @method integer getSubAppId() 获取<p>子应用 ID。</p>
 * @method void setSubAppId(integer $SubAppId) 设置<p>子应用 ID。</p>
 * @method string getSubAppIdName() 获取<p>子应用名称。</p>
 * @method void setSubAppIdName(string $SubAppIdName) 设置<p>子应用名称。</p>
 * @method string getDescription() 获取<p>子应用简介。</p>
 * @method void setDescription(string $Description) 设置<p>子应用简介。</p>
 * @method string getCreateTime() 获取<p>子应用创建时间，采用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>子应用创建时间，采用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 * @method string getStatus() 获取<p>子应用状态，有效值：</p><li>On：启用；</li><li>Off：停用。</li><li>Destroying：销毁中。</li><li>Destroyed：销毁完成。</li>
 * @method void setStatus(string $Status) 设置<p>子应用状态，有效值：</p><li>On：启用；</li><li>Off：停用。</li><li>Destroying：销毁中。</li><li>Destroyed：销毁完成。</li>
 * @method string getName() 获取<p>子应用名称（该字段已不推荐使用，建议使用新的子应用名称字段 SubAppIdName）。</p>
 * @method void setName(string $Name) 设置<p>子应用名称（该字段已不推荐使用，建议使用新的子应用名称字段 SubAppIdName）。</p>
 * @method string getMode() 获取<p>此应用的模式，可选值为：</p><ul><li>fileid：仅FileID模式</li><li><ul><li>fileid+path：FileID &amp; Path模式<br>留空时默认选择仅FileID模式</li></ul></li></ul>
 * @method void setMode(string $Mode) 设置<p>此应用的模式，可选值为：</p><ul><li>fileid：仅FileID模式</li><li><ul><li>fileid+path：FileID &amp; Path模式<br>留空时默认选择仅FileID模式</li></ul></li></ul>
 * @method array getStorageRegions() 获取<p>子应用已启用的存储地域。</p>
 * @method void setStorageRegions(array $StorageRegions) 设置<p>子应用已启用的存储地域。</p>
 * @method array getTags() 获取<p>子应用绑定的tag。</p>
 * @method void setTags(array $Tags) 设置<p>子应用绑定的tag。</p>
 */
class SubAppIdInfo extends AbstractModel
{
    /**
     * @var integer <p>子应用 ID。</p>
     */
    public $SubAppId;

    /**
     * @var string <p>子应用名称。</p>
     */
    public $SubAppIdName;

    /**
     * @var string <p>子应用简介。</p>
     */
    public $Description;

    /**
     * @var string <p>子应用创建时间，采用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
     */
    public $CreateTime;

    /**
     * @var string <p>子应用状态，有效值：</p><li>On：启用；</li><li>Off：停用。</li><li>Destroying：销毁中。</li><li>Destroyed：销毁完成。</li>
     */
    public $Status;

    /**
     * @var string <p>子应用名称（该字段已不推荐使用，建议使用新的子应用名称字段 SubAppIdName）。</p>
     */
    public $Name;

    /**
     * @var string <p>此应用的模式，可选值为：</p><ul><li>fileid：仅FileID模式</li><li><ul><li>fileid+path：FileID &amp; Path模式<br>留空时默认选择仅FileID模式</li></ul></li></ul>
     */
    public $Mode;

    /**
     * @var array <p>子应用已启用的存储地域。</p>
     */
    public $StorageRegions;

    /**
     * @var array <p>子应用绑定的tag。</p>
     */
    public $Tags;

    /**
     * @param integer $SubAppId <p>子应用 ID。</p>
     * @param string $SubAppIdName <p>子应用名称。</p>
     * @param string $Description <p>子应用简介。</p>
     * @param string $CreateTime <p>子应用创建时间，采用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
     * @param string $Status <p>子应用状态，有效值：</p><li>On：启用；</li><li>Off：停用。</li><li>Destroying：销毁中。</li><li>Destroyed：销毁完成。</li>
     * @param string $Name <p>子应用名称（该字段已不推荐使用，建议使用新的子应用名称字段 SubAppIdName）。</p>
     * @param string $Mode <p>此应用的模式，可选值为：</p><ul><li>fileid：仅FileID模式</li><li><ul><li>fileid+path：FileID &amp; Path模式<br>留空时默认选择仅FileID模式</li></ul></li></ul>
     * @param array $StorageRegions <p>子应用已启用的存储地域。</p>
     * @param array $Tags <p>子应用绑定的tag。</p>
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
        if (array_key_exists("SubAppId",$param) and $param["SubAppId"] !== null) {
            $this->SubAppId = $param["SubAppId"];
        }

        if (array_key_exists("SubAppIdName",$param) and $param["SubAppIdName"] !== null) {
            $this->SubAppIdName = $param["SubAppIdName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("StorageRegions",$param) and $param["StorageRegions"] !== null) {
            $this->StorageRegions = $param["StorageRegions"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new ResourceTag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
