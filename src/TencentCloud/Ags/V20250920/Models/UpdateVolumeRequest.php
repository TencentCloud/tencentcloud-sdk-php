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
 * UpdateVolume请求参数结构体
 *
 * @method string getVolumeId() 获取<p>稳定 Volume ID，格式 vol-xxxxxxxx</p>
 * @method void setVolumeId(string $VolumeId) 设置<p>稳定 Volume ID，格式 vol-xxxxxxxx</p>
 * @method array getTags() 获取<p>标签</p>
 * @method void setTags(array $Tags) 设置<p>标签</p>
 * @method string getVolumeName() 获取<p>volume 名称</p><p> 和 VolumeId 二选一</p>
 * @method void setVolumeName(string $VolumeName) 设置<p>volume 名称</p><p> 和 VolumeId 二选一</p>
 */
class UpdateVolumeRequest extends AbstractModel
{
    /**
     * @var string <p>稳定 Volume ID，格式 vol-xxxxxxxx</p>
     */
    public $VolumeId;

    /**
     * @var array <p>标签</p>
     */
    public $Tags;

    /**
     * @var string <p>volume 名称</p><p> 和 VolumeId 二选一</p>
     */
    public $VolumeName;

    /**
     * @param string $VolumeId <p>稳定 Volume ID，格式 vol-xxxxxxxx</p>
     * @param array $Tags <p>标签</p>
     * @param string $VolumeName <p>volume 名称</p><p> 和 VolumeId 二选一</p>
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
        if (array_key_exists("VolumeId",$param) and $param["VolumeId"] !== null) {
            $this->VolumeId = $param["VolumeId"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("VolumeName",$param) and $param["VolumeName"] !== null) {
            $this->VolumeName = $param["VolumeName"];
        }
    }
}
