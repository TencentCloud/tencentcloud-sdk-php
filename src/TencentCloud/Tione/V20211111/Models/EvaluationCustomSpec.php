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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 评测任务配置
 *
 * @method string getSpecId() 获取ID
 * @method void setSpecId(string $SpecId) 设置ID
 * @method string getName() 获取名称
 * @method void setName(string $Name) 设置名称
 * @method string getUin() 获取创建者主账号
 * @method void setUin(string $Uin) 设置创建者主账号
 * @method string getSubUin() 获取创建者子账号
 * @method void setSubUin(string $SubUin) 设置创建者子账号
 * @method string getSubUinName() 获取创建者名称
 * @method void setSubUinName(string $SubUinName) 设置创建者名称
 * @method string getCreateTime() 获取创建时间（RFC3339）
 * @method void setCreateTime(string $CreateTime) 设置创建时间（RFC3339）
 * @method string getUpdateTime() 获取更新时间（RFC3339）
 * @method void setUpdateTime(string $UpdateTime) 设置更新时间（RFC3339）
 * @method array getTags() 获取标签
 * @method void setTags(array $Tags) 设置标签
 * @method ImageInfo getImageInfo() 获取镜像
 * @method void setImageInfo(ImageInfo $ImageInfo) 设置镜像
 * @method string getStartCommand() 获取启动命令
 * @method void setStartCommand(string $StartCommand) 设置启动命令
 * @method array getEnvs() 获取环境变量
 * @method void setEnvs(array $Envs) 设置环境变量
 * @method array getMountSpecs() 获取挂载配置
 * @method void setMountSpecs(array $MountSpecs) 设置挂载配置
 * @method string getDescription() 获取用户备注
 * @method void setDescription(string $Description) 设置用户备注
 * @method string getTiProjectId() 获取资源所属工作空间 ID，默认空间为 "0"；仅列表查询返回，创建与编辑时忽略本字段
 * @method void setTiProjectId(string $TiProjectId) 设置资源所属工作空间 ID，默认空间为 "0"；仅列表查询返回，创建与编辑时忽略本字段
 */
class EvaluationCustomSpec extends AbstractModel
{
    /**
     * @var string ID
     */
    public $SpecId;

    /**
     * @var string 名称
     */
    public $Name;

    /**
     * @var string 创建者主账号
     */
    public $Uin;

    /**
     * @var string 创建者子账号
     */
    public $SubUin;

    /**
     * @var string 创建者名称
     */
    public $SubUinName;

    /**
     * @var string 创建时间（RFC3339）
     */
    public $CreateTime;

    /**
     * @var string 更新时间（RFC3339）
     */
    public $UpdateTime;

    /**
     * @var array 标签
     */
    public $Tags;

    /**
     * @var ImageInfo 镜像
     */
    public $ImageInfo;

    /**
     * @var string 启动命令
     */
    public $StartCommand;

    /**
     * @var array 环境变量
     */
    public $Envs;

    /**
     * @var array 挂载配置
     */
    public $MountSpecs;

    /**
     * @var string 用户备注
     */
    public $Description;

    /**
     * @var string 资源所属工作空间 ID，默认空间为 "0"；仅列表查询返回，创建与编辑时忽略本字段
     */
    public $TiProjectId;

    /**
     * @param string $SpecId ID
     * @param string $Name 名称
     * @param string $Uin 创建者主账号
     * @param string $SubUin 创建者子账号
     * @param string $SubUinName 创建者名称
     * @param string $CreateTime 创建时间（RFC3339）
     * @param string $UpdateTime 更新时间（RFC3339）
     * @param array $Tags 标签
     * @param ImageInfo $ImageInfo 镜像
     * @param string $StartCommand 启动命令
     * @param array $Envs 环境变量
     * @param array $MountSpecs 挂载配置
     * @param string $Description 用户备注
     * @param string $TiProjectId 资源所属工作空间 ID，默认空间为 "0"；仅列表查询返回，创建与编辑时忽略本字段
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
        if (array_key_exists("SpecId",$param) and $param["SpecId"] !== null) {
            $this->SpecId = $param["SpecId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("SubUin",$param) and $param["SubUin"] !== null) {
            $this->SubUin = $param["SubUin"];
        }

        if (array_key_exists("SubUinName",$param) and $param["SubUinName"] !== null) {
            $this->SubUinName = $param["SubUinName"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("ImageInfo",$param) and $param["ImageInfo"] !== null) {
            $this->ImageInfo = new ImageInfo();
            $this->ImageInfo->deserialize($param["ImageInfo"]);
        }

        if (array_key_exists("StartCommand",$param) and $param["StartCommand"] !== null) {
            $this->StartCommand = $param["StartCommand"];
        }

        if (array_key_exists("Envs",$param) and $param["Envs"] !== null) {
            $this->Envs = [];
            foreach ($param["Envs"] as $key => $value){
                $obj = new EvaluationFrameworkEnv();
                $obj->deserialize($value);
                array_push($this->Envs, $obj);
            }
        }

        if (array_key_exists("MountSpecs",$param) and $param["MountSpecs"] !== null) {
            $this->MountSpecs = [];
            foreach ($param["MountSpecs"] as $key => $value){
                $obj = new EvaluationMountSpec();
                $obj->deserialize($value);
                array_push($this->MountSpecs, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }
    }
}
