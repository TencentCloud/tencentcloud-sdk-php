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
 * CreateVolumeTemplate请求参数结构体
 *
 * @method string getVolumeTemplateName() 获取<p>volume 模板名称</p>
 * @method void setVolumeTemplateName(string $VolumeTemplateName) 设置<p>volume 模板名称</p>
 * @method string getAccessMode() 获取<p>访问模式：ReadWriteOnce、ReadWriteMany 或 ReadOnlyMany</p><p>枚举值：</p><ul><li>ReadWriteOnce： 单实例独占读写</li><li>ReadWriteMany： 多实例共享读写</li><li>ReadOnlyMany： 多实例共享只读</li></ul>
 * @method void setAccessMode(string $AccessMode) 设置<p>访问模式：ReadWriteOnce、ReadWriteMany 或 ReadOnlyMany</p><p>枚举值：</p><ul><li>ReadWriteOnce： 单实例独占读写</li><li>ReadWriteMany： 多实例共享读写</li><li>ReadOnlyMany： 多实例共享只读</li></ul>
 * @method string getReclaimPolicy() 获取<p>回收策略：Retain 或 Delete</p><p>枚举值：</p><ul><li>Retain： 派生出的 Volume 在被沙箱使用后会保留</li><li>Delete： 派生出的 Volume 在沙箱删除后会跟随删除</li></ul>
 * @method void setReclaimPolicy(string $ReclaimPolicy) 设置<p>回收策略：Retain 或 Delete</p><p>枚举值：</p><ul><li>Retain： 派生出的 Volume 在被沙箱使用后会保留</li><li>Delete： 派生出的 Volume 在沙箱删除后会跟随删除</li></ul>
 * @method StorageSpec getStorageSpec() 获取<p>模板存储规格；内部类型字段与 StorageType 一致</p>
 * @method void setStorageSpec(StorageSpec $StorageSpec) 设置<p>模板存储规格；内部类型字段与 StorageType 一致</p>
 * @method string getStorageType() 获取<p>存储类型，例如 Cos、Cfs、AgentBucket、AgentCBS；StorageSpec 或 Storage 中对应类型的字段必须与该值一致</p>
 * @method void setStorageType(string $StorageType) 设置<p>存储类型，例如 Cos、Cfs、AgentBucket、AgentCBS；StorageSpec 或 Storage 中对应类型的字段必须与该值一致</p>
 * @method string getVolumeNamePattern() 获取<p>派生 Volume 名称模板，可包含 ${reuse_key}</p>
 * @method void setVolumeNamePattern(string $VolumeNamePattern) 设置<p>派生 Volume 名称模板，可包含 ${reuse_key}</p>
 * @method string getDefaultCapacity() 获取<p>预留容量字段，COS/CFS 不生效</p>
 * @method void setDefaultCapacity(string $DefaultCapacity) 设置<p>预留容量字段，COS/CFS 不生效</p>
 * @method string getStorageRoleArn() 获取<p>访问底层存储使用的角色 ARN</p>
 * @method void setStorageRoleArn(string $StorageRoleArn) 设置<p>访问底层存储使用的角色 ARN</p>
 * @method array getTags() 获取<p>资源标签</p>
 * @method void setTags(array $Tags) 设置<p>资源标签</p>
 * @method string getClientToken() 获取<p>幂等 Token，最长 64 字符</p>
 * @method void setClientToken(string $ClientToken) 设置<p>幂等 Token，最长 64 字符</p>
 */
class CreateVolumeTemplateRequest extends AbstractModel
{
    /**
     * @var string <p>volume 模板名称</p>
     */
    public $VolumeTemplateName;

    /**
     * @var string <p>访问模式：ReadWriteOnce、ReadWriteMany 或 ReadOnlyMany</p><p>枚举值：</p><ul><li>ReadWriteOnce： 单实例独占读写</li><li>ReadWriteMany： 多实例共享读写</li><li>ReadOnlyMany： 多实例共享只读</li></ul>
     */
    public $AccessMode;

    /**
     * @var string <p>回收策略：Retain 或 Delete</p><p>枚举值：</p><ul><li>Retain： 派生出的 Volume 在被沙箱使用后会保留</li><li>Delete： 派生出的 Volume 在沙箱删除后会跟随删除</li></ul>
     */
    public $ReclaimPolicy;

    /**
     * @var StorageSpec <p>模板存储规格；内部类型字段与 StorageType 一致</p>
     */
    public $StorageSpec;

    /**
     * @var string <p>存储类型，例如 Cos、Cfs、AgentBucket、AgentCBS；StorageSpec 或 Storage 中对应类型的字段必须与该值一致</p>
     */
    public $StorageType;

    /**
     * @var string <p>派生 Volume 名称模板，可包含 ${reuse_key}</p>
     */
    public $VolumeNamePattern;

    /**
     * @var string <p>预留容量字段，COS/CFS 不生效</p>
     */
    public $DefaultCapacity;

    /**
     * @var string <p>访问底层存储使用的角色 ARN</p>
     */
    public $StorageRoleArn;

    /**
     * @var array <p>资源标签</p>
     */
    public $Tags;

    /**
     * @var string <p>幂等 Token，最长 64 字符</p>
     */
    public $ClientToken;

    /**
     * @param string $VolumeTemplateName <p>volume 模板名称</p>
     * @param string $AccessMode <p>访问模式：ReadWriteOnce、ReadWriteMany 或 ReadOnlyMany</p><p>枚举值：</p><ul><li>ReadWriteOnce： 单实例独占读写</li><li>ReadWriteMany： 多实例共享读写</li><li>ReadOnlyMany： 多实例共享只读</li></ul>
     * @param string $ReclaimPolicy <p>回收策略：Retain 或 Delete</p><p>枚举值：</p><ul><li>Retain： 派生出的 Volume 在被沙箱使用后会保留</li><li>Delete： 派生出的 Volume 在沙箱删除后会跟随删除</li></ul>
     * @param StorageSpec $StorageSpec <p>模板存储规格；内部类型字段与 StorageType 一致</p>
     * @param string $StorageType <p>存储类型，例如 Cos、Cfs、AgentBucket、AgentCBS；StorageSpec 或 Storage 中对应类型的字段必须与该值一致</p>
     * @param string $VolumeNamePattern <p>派生 Volume 名称模板，可包含 ${reuse_key}</p>
     * @param string $DefaultCapacity <p>预留容量字段，COS/CFS 不生效</p>
     * @param string $StorageRoleArn <p>访问底层存储使用的角色 ARN</p>
     * @param array $Tags <p>资源标签</p>
     * @param string $ClientToken <p>幂等 Token，最长 64 字符</p>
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
        if (array_key_exists("VolumeTemplateName",$param) and $param["VolumeTemplateName"] !== null) {
            $this->VolumeTemplateName = $param["VolumeTemplateName"];
        }

        if (array_key_exists("AccessMode",$param) and $param["AccessMode"] !== null) {
            $this->AccessMode = $param["AccessMode"];
        }

        if (array_key_exists("ReclaimPolicy",$param) and $param["ReclaimPolicy"] !== null) {
            $this->ReclaimPolicy = $param["ReclaimPolicy"];
        }

        if (array_key_exists("StorageSpec",$param) and $param["StorageSpec"] !== null) {
            $this->StorageSpec = new StorageSpec();
            $this->StorageSpec->deserialize($param["StorageSpec"]);
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("VolumeNamePattern",$param) and $param["VolumeNamePattern"] !== null) {
            $this->VolumeNamePattern = $param["VolumeNamePattern"];
        }

        if (array_key_exists("DefaultCapacity",$param) and $param["DefaultCapacity"] !== null) {
            $this->DefaultCapacity = $param["DefaultCapacity"];
        }

        if (array_key_exists("StorageRoleArn",$param) and $param["StorageRoleArn"] !== null) {
            $this->StorageRoleArn = $param["StorageRoleArn"];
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
    }
}
