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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateVolumeTemplate请求参数结构体
 *
 * @method string getVolumeTemplateId() 获取<p>稳定 VolumeTemplate ID，格式 volt-xxxxxxxx</p>
 * @method void setVolumeTemplateId(string $VolumeTemplateId) 设置<p>稳定 VolumeTemplate ID，格式 volt-xxxxxxxx</p>
 * @method array getTags() 获取<p>标签</p>
 * @method void setTags(array $Tags) 设置<p>标签</p>
 * @method string getDefaultCapacity() 获取<p>默认容量</p>
 * @method void setDefaultCapacity(string $DefaultCapacity) 设置<p>默认容量</p>
 * @method string getVolumeTemplateName() 获取<p>Template 名称</p><p>和VolumeTemplateId 二选一</p>
 * @method void setVolumeTemplateName(string $VolumeTemplateName) 设置<p>Template 名称</p><p>和VolumeTemplateId 二选一</p>
 */
class UpdateVolumeTemplateRequest extends AbstractModel
{
    /**
     * @var string <p>稳定 VolumeTemplate ID，格式 volt-xxxxxxxx</p>
     */
    public $VolumeTemplateId;

    /**
     * @var array <p>标签</p>
     */
    public $Tags;

    /**
     * @var string <p>默认容量</p>
     */
    public $DefaultCapacity;

    /**
     * @var string <p>Template 名称</p><p>和VolumeTemplateId 二选一</p>
     */
    public $VolumeTemplateName;

    /**
     * @param string $VolumeTemplateId <p>稳定 VolumeTemplate ID，格式 volt-xxxxxxxx</p>
     * @param array $Tags <p>标签</p>
     * @param string $DefaultCapacity <p>默认容量</p>
     * @param string $VolumeTemplateName <p>Template 名称</p><p>和VolumeTemplateId 二选一</p>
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
        if (array_key_exists("VolumeTemplateId",$param) and $param["VolumeTemplateId"] !== null) {
            $this->VolumeTemplateId = $param["VolumeTemplateId"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("DefaultCapacity",$param) and $param["DefaultCapacity"] !== null) {
            $this->DefaultCapacity = $param["DefaultCapacity"];
        }

        if (array_key_exists("VolumeTemplateName",$param) and $param["VolumeTemplateName"] !== null) {
            $this->VolumeTemplateName = $param["VolumeTemplateName"];
        }
    }
}
