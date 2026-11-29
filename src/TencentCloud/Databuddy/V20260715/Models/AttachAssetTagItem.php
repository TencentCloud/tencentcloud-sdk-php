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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 单个资产打标项（BatchAttachAssetTag 接口 Items 列表的元素）
 *
 * @method string getAssetType() 获取资产类型（必填），如 TABLE、VIEW 等；来源：SearchAsset 返回的 Items[].AssetType
 * @method void setAssetType(string $AssetType) 设置资产类型（必填），如 TABLE、VIEW 等；来源：SearchAsset 返回的 Items[].AssetType
 * @method string getAssetGuid() 获取资产全局ID（必填）；来源：SearchAsset 返回的 Items[].AssetGuid
 * @method void setAssetGuid(string $AssetGuid) 设置资产全局ID（必填）；来源：SearchAsset 返回的 Items[].AssetGuid
 * @method array getTags() 获取资产级标签列表（可选），单个资产上限50个
 * @method void setTags(array $Tags) 设置资产级标签列表（可选），单个资产上限50个
 * @method array getFieldTags() 获取字段级标签列表（可选），TagId=-1时视为清除标记
 * @method void setFieldTags(array $FieldTags) 设置字段级标签列表（可选），TagId=-1时视为清除标记
 */
class AttachAssetTagItem extends AbstractModel
{
    /**
     * @var string 资产类型（必填），如 TABLE、VIEW 等；来源：SearchAsset 返回的 Items[].AssetType
     */
    public $AssetType;

    /**
     * @var string 资产全局ID（必填）；来源：SearchAsset 返回的 Items[].AssetGuid
     */
    public $AssetGuid;

    /**
     * @var array 资产级标签列表（可选），单个资产上限50个
     */
    public $Tags;

    /**
     * @var array 字段级标签列表（可选），TagId=-1时视为清除标记
     */
    public $FieldTags;

    /**
     * @param string $AssetType 资产类型（必填），如 TABLE、VIEW 等；来源：SearchAsset 返回的 Items[].AssetType
     * @param string $AssetGuid 资产全局ID（必填）；来源：SearchAsset 返回的 Items[].AssetGuid
     * @param array $Tags 资产级标签列表（可选），单个资产上限50个
     * @param array $FieldTags 字段级标签列表（可选），TagId=-1时视为清除标记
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
        if (array_key_exists("AssetType",$param) and $param["AssetType"] !== null) {
            $this->AssetType = $param["AssetType"];
        }

        if (array_key_exists("AssetGuid",$param) and $param["AssetGuid"] !== null) {
            $this->AssetGuid = $param["AssetGuid"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new AttachTagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("FieldTags",$param) and $param["FieldTags"] !== null) {
            $this->FieldTags = [];
            foreach ($param["FieldTags"] as $key => $value){
                $obj = new AssetFieldTagInfo();
                $obj->deserialize($value);
                array_push($this->FieldTags, $obj);
            }
        }
    }
}
