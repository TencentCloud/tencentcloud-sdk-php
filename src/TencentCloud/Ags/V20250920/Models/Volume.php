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
 * 沙箱存储
 *
 * @method string getVolumeId() 获取<p>数据卷唯一标识。</p><p>参数格式：以 vol- 开头，后接 UUID 字符串。</p><p>请使用接口返回的完整 ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVolumeId(string $VolumeId) 设置<p>数据卷唯一标识。</p><p>参数格式：以 vol- 开头，后接 UUID 字符串。</p><p>请使用接口返回的完整 ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getVolumeName() 获取<p>Volume 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVolumeName(string $VolumeName) 设置<p>Volume 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAccessMode() 获取<p>数据卷访问模式。</p><p>枚举值：</p><ul><li>ReadWriteOnce： 同一个数据卷同一时间仅允许一个沙箱实例读写挂载。</li><li>ReadWriteMany： 允许多个沙箱实例同时读写挂载同一个数据卷。</li><li>ReadOnlyMany： 允许多个沙箱实例同时只读挂载同一个数据卷。</li></ul><p>访问模式约束同一个数据卷的并发挂载能力。AgentCBS 数据卷使用 ReadWriteOnce。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAccessMode(string $AccessMode) 设置<p>数据卷访问模式。</p><p>枚举值：</p><ul><li>ReadWriteOnce： 同一个数据卷同一时间仅允许一个沙箱实例读写挂载。</li><li>ReadWriteMany： 允许多个沙箱实例同时读写挂载同一个数据卷。</li><li>ReadOnlyMany： 允许多个沙箱实例同时只读挂载同一个数据卷。</li></ul><p>访问模式约束同一个数据卷的并发挂载能力。AgentCBS 数据卷使用 ReadWriteOnce。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getReclaimPolicy() 获取<p>数据卷回收策略。</p><p>枚举值：</p><ul><li>Retain： 沙箱实例停止后保留数据卷。</li><li>Delete： 沙箱实例停止后自动删除模板派生的 ReadWriteOnce 数据卷记录；不会删除 COS/CFS 底层数据。</li></ul><p>独立创建的数据卷使用 Retain；模板派生数据卷继承模板策略。ReadWriteMany 和 ReadOnlyMany 数据卷不会因单个实例停止而自动回收。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setReclaimPolicy(string $ReclaimPolicy) 设置<p>数据卷回收策略。</p><p>枚举值：</p><ul><li>Retain： 沙箱实例停止后保留数据卷。</li><li>Delete： 沙箱实例停止后自动删除模板派生的 ReadWriteOnce 数据卷记录；不会删除 COS/CFS 底层数据。</li></ul><p>独立创建的数据卷使用 Retain；模板派生数据卷继承模板策略。ReadWriteMany 和 ReadOnlyMany 数据卷不会因单个实例停止而自动回收。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>数据卷生命周期状态。</p><p>枚举值：</p><ul><li>CREATING： 创建中。</li><li>ACTIVE： 可供引用和挂载。</li><li>DELETING： 删除中。</li><li>DELETED： 已删除。</li><li>FAILED： 创建失败。</li></ul><p>该字段不区分已挂载和未挂载；ReadWriteOnce 数据卷的当前挂载实例见 MountedInstanceId。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>数据卷生命周期状态。</p><p>枚举值：</p><ul><li>CREATING： 创建中。</li><li>ACTIVE： 可供引用和挂载。</li><li>DELETING： 删除中。</li><li>DELETED： 已删除。</li><li>FAILED： 创建失败。</li></ul><p>该字段不区分已挂载和未挂载；ReadWriteOnce 数据卷的当前挂载实例见 MountedInstanceId。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStorageType() 获取<p>数据卷存储类型。</p><p>枚举值：</p><ul><li>Cos： COS 对象存储。</li><li>Cfs： CFS 文件存储，包含 AgentCFS。</li><li>AgentCbs： AgentCBS 数据盘。</li></ul><p>Storage 中的对应成员与该值一致。AgentCFS 使用 Cfs 类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStorageType(string $StorageType) 设置<p>数据卷存储类型。</p><p>枚举值：</p><ul><li>Cos： COS 对象存储。</li><li>Cfs： CFS 文件存储，包含 AgentCFS。</li><li>AgentCbs： AgentCBS 数据盘。</li></ul><p>Storage 中的对应成员与该值一致。AgentCFS 使用 Cfs 类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method Storage getStorage() 获取<p>真实存储信息；内部类型字段与 StorageType 一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStorage(Storage $Storage) 设置<p>真实存储信息；内部类型字段与 StorageType 一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getVolumeTemplateId() 获取<p>派生数据卷的来源存储模板 ID。</p><p>参数格式：volt-xxxxxxxx。</p><p>仅模板派生的数据卷返回；独立创建的数据卷不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVolumeTemplateId(string $VolumeTemplateId) 设置<p>派生数据卷的来源存储模板 ID。</p><p>参数格式：volt-xxxxxxxx。</p><p>仅模板派生的数据卷返回；独立创建的数据卷不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getReuseKey() 获取<p>模板派生数据卷实际使用的复用键。</p><p>与来源模板共同标识派生卷的复用身份，独立创建的数据卷不返回。未显式指定复用键时，ReadWriteOnce 使用系统生成的唯一键，ReadWriteMany 和 ReadOnlyMany 使用 <code>__shared__</code>。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setReuseKey(string $ReuseKey) 设置<p>模板派生数据卷实际使用的复用键。</p><p>与来源模板共同标识派生卷的复用身份，独立创建的数据卷不返回。未显式指定复用键时，ReadWriteOnce 使用系统生成的唯一键，ReadWriteMany 和 ReadOnlyMany 使用 <code>__shared__</code>。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCapacity() 获取<p>AgentCBS 数据盘容量。</p><p>参数格式：正整数后接 Gi，不包含前导零。</p><p>仅 AgentCbs 类型使用该字段；COS/CFS 数据卷不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCapacity(string $Capacity) 设置<p>AgentCBS 数据盘容量。</p><p>参数格式：正整数后接 Gi，不包含前导零。</p><p>仅 AgentCbs 类型使用该字段；COS/CFS 数据卷不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTags() 获取<p>Standalone 自有标签；派生 Volume 投影模板标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTags(array $Tags) 设置<p>Standalone 自有标签；派生 Volume 投影模板标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedAt() 获取<p>数据卷创建时间。</p><p>参数格式：UTC 时间，格式为 YYYY-MM-DDTHH:mm:ssZ。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreatedAt(string $CreatedAt) 设置<p>数据卷创建时间。</p><p>参数格式：UTC 时间，格式为 YYYY-MM-DDTHH:mm:ssZ。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdatedAt() 获取<p>数据卷更新时间。</p><p>参数格式：UTC 时间，格式为 YYYY-MM-DDTHH:mm:ssZ。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdatedAt(string $UpdatedAt) 设置<p>数据卷更新时间。</p><p>参数格式：UTC 时间，格式为 YYYY-MM-DDTHH:mm:ssZ。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStorageRoleArn() 获取<p>数据卷预留的存储访问角色 ARN。</p><p>当前仅保存并返回该配置，不作为数据卷存储凭证来源；实际凭证仍使用 SandboxTool.RoleArn。未配置时不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStorageRoleArn(string $StorageRoleArn) 设置<p>数据卷预留的存储访问角色 ARN。</p><p>当前仅保存并返回该配置，不作为数据卷存储凭证来源；实际凭证仍使用 SandboxTool.RoleArn。未配置时不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMountedInstanceId() 获取<p>当前挂载该 ReadWriteOnce 数据卷的沙箱实例 ID。</p><p>未挂载或访问模式不是 ReadWriteOnce 时不返回。</p>
 * @method void setMountedInstanceId(string $MountedInstanceId) 设置<p>当前挂载该 ReadWriteOnce 数据卷的沙箱实例 ID。</p><p>未挂载或访问模式不是 ReadWriteOnce 时不返回。</p>
 */
class Volume extends AbstractModel
{
    /**
     * @var string <p>数据卷唯一标识。</p><p>参数格式：以 vol- 开头，后接 UUID 字符串。</p><p>请使用接口返回的完整 ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VolumeId;

    /**
     * @var string <p>Volume 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VolumeName;

    /**
     * @var string <p>数据卷访问模式。</p><p>枚举值：</p><ul><li>ReadWriteOnce： 同一个数据卷同一时间仅允许一个沙箱实例读写挂载。</li><li>ReadWriteMany： 允许多个沙箱实例同时读写挂载同一个数据卷。</li><li>ReadOnlyMany： 允许多个沙箱实例同时只读挂载同一个数据卷。</li></ul><p>访问模式约束同一个数据卷的并发挂载能力。AgentCBS 数据卷使用 ReadWriteOnce。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AccessMode;

    /**
     * @var string <p>数据卷回收策略。</p><p>枚举值：</p><ul><li>Retain： 沙箱实例停止后保留数据卷。</li><li>Delete： 沙箱实例停止后自动删除模板派生的 ReadWriteOnce 数据卷记录；不会删除 COS/CFS 底层数据。</li></ul><p>独立创建的数据卷使用 Retain；模板派生数据卷继承模板策略。ReadWriteMany 和 ReadOnlyMany 数据卷不会因单个实例停止而自动回收。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ReclaimPolicy;

    /**
     * @var string <p>数据卷生命周期状态。</p><p>枚举值：</p><ul><li>CREATING： 创建中。</li><li>ACTIVE： 可供引用和挂载。</li><li>DELETING： 删除中。</li><li>DELETED： 已删除。</li><li>FAILED： 创建失败。</li></ul><p>该字段不区分已挂载和未挂载；ReadWriteOnce 数据卷的当前挂载实例见 MountedInstanceId。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var string <p>数据卷存储类型。</p><p>枚举值：</p><ul><li>Cos： COS 对象存储。</li><li>Cfs： CFS 文件存储，包含 AgentCFS。</li><li>AgentCbs： AgentCBS 数据盘。</li></ul><p>Storage 中的对应成员与该值一致。AgentCFS 使用 Cfs 类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StorageType;

    /**
     * @var Storage <p>真实存储信息；内部类型字段与 StorageType 一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Storage;

    /**
     * @var string <p>派生数据卷的来源存储模板 ID。</p><p>参数格式：volt-xxxxxxxx。</p><p>仅模板派生的数据卷返回；独立创建的数据卷不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VolumeTemplateId;

    /**
     * @var string <p>模板派生数据卷实际使用的复用键。</p><p>与来源模板共同标识派生卷的复用身份，独立创建的数据卷不返回。未显式指定复用键时，ReadWriteOnce 使用系统生成的唯一键，ReadWriteMany 和 ReadOnlyMany 使用 <code>__shared__</code>。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ReuseKey;

    /**
     * @var string <p>AgentCBS 数据盘容量。</p><p>参数格式：正整数后接 Gi，不包含前导零。</p><p>仅 AgentCbs 类型使用该字段；COS/CFS 数据卷不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Capacity;

    /**
     * @var array <p>Standalone 自有标签；派生 Volume 投影模板标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Tags;

    /**
     * @var string <p>数据卷创建时间。</p><p>参数格式：UTC 时间，格式为 YYYY-MM-DDTHH:mm:ssZ。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreatedAt;

    /**
     * @var string <p>数据卷更新时间。</p><p>参数格式：UTC 时间，格式为 YYYY-MM-DDTHH:mm:ssZ。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdatedAt;

    /**
     * @var string <p>数据卷预留的存储访问角色 ARN。</p><p>当前仅保存并返回该配置，不作为数据卷存储凭证来源；实际凭证仍使用 SandboxTool.RoleArn。未配置时不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StorageRoleArn;

    /**
     * @var string <p>当前挂载该 ReadWriteOnce 数据卷的沙箱实例 ID。</p><p>未挂载或访问模式不是 ReadWriteOnce 时不返回。</p>
     */
    public $MountedInstanceId;

    /**
     * @param string $VolumeId <p>数据卷唯一标识。</p><p>参数格式：以 vol- 开头，后接 UUID 字符串。</p><p>请使用接口返回的完整 ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $VolumeName <p>Volume 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AccessMode <p>数据卷访问模式。</p><p>枚举值：</p><ul><li>ReadWriteOnce： 同一个数据卷同一时间仅允许一个沙箱实例读写挂载。</li><li>ReadWriteMany： 允许多个沙箱实例同时读写挂载同一个数据卷。</li><li>ReadOnlyMany： 允许多个沙箱实例同时只读挂载同一个数据卷。</li></ul><p>访问模式约束同一个数据卷的并发挂载能力。AgentCBS 数据卷使用 ReadWriteOnce。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ReclaimPolicy <p>数据卷回收策略。</p><p>枚举值：</p><ul><li>Retain： 沙箱实例停止后保留数据卷。</li><li>Delete： 沙箱实例停止后自动删除模板派生的 ReadWriteOnce 数据卷记录；不会删除 COS/CFS 底层数据。</li></ul><p>独立创建的数据卷使用 Retain；模板派生数据卷继承模板策略。ReadWriteMany 和 ReadOnlyMany 数据卷不会因单个实例停止而自动回收。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>数据卷生命周期状态。</p><p>枚举值：</p><ul><li>CREATING： 创建中。</li><li>ACTIVE： 可供引用和挂载。</li><li>DELETING： 删除中。</li><li>DELETED： 已删除。</li><li>FAILED： 创建失败。</li></ul><p>该字段不区分已挂载和未挂载；ReadWriteOnce 数据卷的当前挂载实例见 MountedInstanceId。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StorageType <p>数据卷存储类型。</p><p>枚举值：</p><ul><li>Cos： COS 对象存储。</li><li>Cfs： CFS 文件存储，包含 AgentCFS。</li><li>AgentCbs： AgentCBS 数据盘。</li></ul><p>Storage 中的对应成员与该值一致。AgentCFS 使用 Cfs 类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param Storage $Storage <p>真实存储信息；内部类型字段与 StorageType 一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $VolumeTemplateId <p>派生数据卷的来源存储模板 ID。</p><p>参数格式：volt-xxxxxxxx。</p><p>仅模板派生的数据卷返回；独立创建的数据卷不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ReuseKey <p>模板派生数据卷实际使用的复用键。</p><p>与来源模板共同标识派生卷的复用身份，独立创建的数据卷不返回。未显式指定复用键时，ReadWriteOnce 使用系统生成的唯一键，ReadWriteMany 和 ReadOnlyMany 使用 <code>__shared__</code>。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Capacity <p>AgentCBS 数据盘容量。</p><p>参数格式：正整数后接 Gi，不包含前导零。</p><p>仅 AgentCbs 类型使用该字段；COS/CFS 数据卷不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Tags <p>Standalone 自有标签；派生 Volume 投影模板标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedAt <p>数据卷创建时间。</p><p>参数格式：UTC 时间，格式为 YYYY-MM-DDTHH:mm:ssZ。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdatedAt <p>数据卷更新时间。</p><p>参数格式：UTC 时间，格式为 YYYY-MM-DDTHH:mm:ssZ。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StorageRoleArn <p>数据卷预留的存储访问角色 ARN。</p><p>当前仅保存并返回该配置，不作为数据卷存储凭证来源；实际凭证仍使用 SandboxTool.RoleArn。未配置时不返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $MountedInstanceId <p>当前挂载该 ReadWriteOnce 数据卷的沙箱实例 ID。</p><p>未挂载或访问模式不是 ReadWriteOnce 时不返回。</p>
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

        if (array_key_exists("VolumeName",$param) and $param["VolumeName"] !== null) {
            $this->VolumeName = $param["VolumeName"];
        }

        if (array_key_exists("AccessMode",$param) and $param["AccessMode"] !== null) {
            $this->AccessMode = $param["AccessMode"];
        }

        if (array_key_exists("ReclaimPolicy",$param) and $param["ReclaimPolicy"] !== null) {
            $this->ReclaimPolicy = $param["ReclaimPolicy"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("Storage",$param) and $param["Storage"] !== null) {
            $this->Storage = new Storage();
            $this->Storage->deserialize($param["Storage"]);
        }

        if (array_key_exists("VolumeTemplateId",$param) and $param["VolumeTemplateId"] !== null) {
            $this->VolumeTemplateId = $param["VolumeTemplateId"];
        }

        if (array_key_exists("ReuseKey",$param) and $param["ReuseKey"] !== null) {
            $this->ReuseKey = $param["ReuseKey"];
        }

        if (array_key_exists("Capacity",$param) and $param["Capacity"] !== null) {
            $this->Capacity = $param["Capacity"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }

        if (array_key_exists("StorageRoleArn",$param) and $param["StorageRoleArn"] !== null) {
            $this->StorageRoleArn = $param["StorageRoleArn"];
        }

        if (array_key_exists("MountedInstanceId",$param) and $param["MountedInstanceId"] !== null) {
            $this->MountedInstanceId = $param["MountedInstanceId"];
        }
    }
}
