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
 * CreateVolume请求参数结构体
 *
 * @method string getVolumeName() 获取<p>数据卷名称</p>
 * @method void setVolumeName(string $VolumeName) 设置<p>数据卷名称</p>
 * @method string getAccessMode() 获取<p>访问模式：ReadWriteOnce、ReadWriteMany 或 ReadOnlyMany</p><p>枚举值：</p><ul><li>ReadWriteOnce： 单实例独占读写</li><li>ReadWriteMany： 多实例共享读写</li><li>ReadOnlyMany： 多实例共享只读</li></ul>
 * @method void setAccessMode(string $AccessMode) 设置<p>访问模式：ReadWriteOnce、ReadWriteMany 或 ReadOnlyMany</p><p>枚举值：</p><ul><li>ReadWriteOnce： 单实例独占读写</li><li>ReadWriteMany： 多实例共享读写</li><li>ReadOnlyMany： 多实例共享只读</li></ul>
 * @method string getStorageType() 获取<p>存储类型，例如 Cos、Cfs、AgentBucket；StorageSpec 或 Storage 中对应类型的字段必须与该值一致；Volume 必填，模板派生 Volume 从 VolumeTemplate 继承</p><p>枚举值：</p><ul><li>Cos： 使用 Cos 作为 Volume 存储后端</li><li>Cfs： 使用 Cfs 作为存储后端</li></ul>
 * @method void setStorageType(string $StorageType) 设置<p>存储类型，例如 Cos、Cfs、AgentBucket；StorageSpec 或 Storage 中对应类型的字段必须与该值一致；Volume 必填，模板派生 Volume 从 VolumeTemplate 继承</p><p>枚举值：</p><ul><li>Cos： 使用 Cos 作为 Volume 存储后端</li><li>Cfs： 使用 Cfs 作为存储后端</li></ul>
 * @method Storage getStorage() 获取<p>Volume 的真实存储信息</p>
 * @method void setStorage(Storage $Storage) 设置<p>Volume 的真实存储信息</p>
 * @method array getTags() 获取<p>标签</p>
 * @method void setTags(array $Tags) 设置<p>标签</p>
 * @method string getClientToken() 获取<p>幂等 Token，最长 64 字符</p>
 * @method void setClientToken(string $ClientToken) 设置<p>幂等 Token，最长 64 字符</p>
 * @method string getStorageRoleArn() 获取<p>访问底层存储使用的角色 ARN （暂未使用，目前使用沙箱工具的角色ARN）</p>
 * @method void setStorageRoleArn(string $StorageRoleArn) 设置<p>访问底层存储使用的角色 ARN （暂未使用，目前使用沙箱工具的角色ARN）</p>
 */
class CreateVolumeRequest extends AbstractModel
{
    /**
     * @var string <p>数据卷名称</p>
     */
    public $VolumeName;

    /**
     * @var string <p>访问模式：ReadWriteOnce、ReadWriteMany 或 ReadOnlyMany</p><p>枚举值：</p><ul><li>ReadWriteOnce： 单实例独占读写</li><li>ReadWriteMany： 多实例共享读写</li><li>ReadOnlyMany： 多实例共享只读</li></ul>
     */
    public $AccessMode;

    /**
     * @var string <p>存储类型，例如 Cos、Cfs、AgentBucket；StorageSpec 或 Storage 中对应类型的字段必须与该值一致；Volume 必填，模板派生 Volume 从 VolumeTemplate 继承</p><p>枚举值：</p><ul><li>Cos： 使用 Cos 作为 Volume 存储后端</li><li>Cfs： 使用 Cfs 作为存储后端</li></ul>
     */
    public $StorageType;

    /**
     * @var Storage <p>Volume 的真实存储信息</p>
     */
    public $Storage;

    /**
     * @var array <p>标签</p>
     */
    public $Tags;

    /**
     * @var string <p>幂等 Token，最长 64 字符</p>
     */
    public $ClientToken;

    /**
     * @var string <p>访问底层存储使用的角色 ARN （暂未使用，目前使用沙箱工具的角色ARN）</p>
     */
    public $StorageRoleArn;

    /**
     * @param string $VolumeName <p>数据卷名称</p>
     * @param string $AccessMode <p>访问模式：ReadWriteOnce、ReadWriteMany 或 ReadOnlyMany</p><p>枚举值：</p><ul><li>ReadWriteOnce： 单实例独占读写</li><li>ReadWriteMany： 多实例共享读写</li><li>ReadOnlyMany： 多实例共享只读</li></ul>
     * @param string $StorageType <p>存储类型，例如 Cos、Cfs、AgentBucket；StorageSpec 或 Storage 中对应类型的字段必须与该值一致；Volume 必填，模板派生 Volume 从 VolumeTemplate 继承</p><p>枚举值：</p><ul><li>Cos： 使用 Cos 作为 Volume 存储后端</li><li>Cfs： 使用 Cfs 作为存储后端</li></ul>
     * @param Storage $Storage <p>Volume 的真实存储信息</p>
     * @param array $Tags <p>标签</p>
     * @param string $ClientToken <p>幂等 Token，最长 64 字符</p>
     * @param string $StorageRoleArn <p>访问底层存储使用的角色 ARN （暂未使用，目前使用沙箱工具的角色ARN）</p>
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
        if (array_key_exists("VolumeName",$param) and $param["VolumeName"] !== null) {
            $this->VolumeName = $param["VolumeName"];
        }

        if (array_key_exists("AccessMode",$param) and $param["AccessMode"] !== null) {
            $this->AccessMode = $param["AccessMode"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("Storage",$param) and $param["Storage"] !== null) {
            $this->Storage = new Storage();
            $this->Storage->deserialize($param["Storage"]);
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("ClientToken",$param) and $param["ClientToken"] !== null) {
            $this->ClientToken = $param["ClientToken"];
        }

        if (array_key_exists("StorageRoleArn",$param) and $param["StorageRoleArn"] !== null) {
            $this->StorageRoleArn = $param["StorageRoleArn"];
        }
    }
}
