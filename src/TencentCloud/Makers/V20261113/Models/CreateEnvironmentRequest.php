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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateEnvironment请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method string getProjectId() 获取<p>项目 ID</p>
 * @method void setProjectId(string $ProjectId) 设置<p>项目 ID</p>
 * @method string getName() 获取<p>环境名称，2~32 个字符</p>
 * @method void setName(string $Name) 设置<p>环境名称，2~32 个字符</p>
 * @method string getSlug() 获取<p>环境标识，2~32 个字符，仅支持字母、数字和中划线，且必须以字母或数字开头和结尾；项目内唯一（不区分大小写）。不传时由 Name 自动生成</p>
 * @method void setSlug(string $Slug) 设置<p>环境标识，2~32 个字符，仅支持字母、数字和中划线，且必须以字母或数字开头和结尾；项目内唯一（不区分大小写）。不传时由 Name 自动生成</p>
 * @method array getBranches() 获取<p>关联的 Git 分支规则列表，支持 glob 通配符，单条最长 255 个字符；不能与项目内其他环境的分支规则重叠。不传默认为空</p>
 * @method void setBranches(array $Branches) 设置<p>关联的 Git 分支规则列表，支持 glob 通配符，单条最长 255 个字符；不能与项目内其他环境的分支规则重叠。不传默认为空</p>
 * @method boolean getAutoDeploy() 获取<p>推送关联分支时是否自动部署，默认 false</p>
 * @method void setAutoDeploy(boolean $AutoDeploy) 设置<p>推送关联分支时是否自动部署，默认 false</p>
 * @method array getEnvVars() 获取<p>环境专属环境变量，创建后作用域固定为当前环境</p>
 * @method void setEnvVars(array $EnvVars) 设置<p>环境专属环境变量，创建后作用域固定为当前环境</p>
 */
class CreateEnvironmentRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>项目 ID</p>
     */
    public $ProjectId;

    /**
     * @var string <p>环境名称，2~32 个字符</p>
     */
    public $Name;

    /**
     * @var string <p>环境标识，2~32 个字符，仅支持字母、数字和中划线，且必须以字母或数字开头和结尾；项目内唯一（不区分大小写）。不传时由 Name 自动生成</p>
     */
    public $Slug;

    /**
     * @var array <p>关联的 Git 分支规则列表，支持 glob 通配符，单条最长 255 个字符；不能与项目内其他环境的分支规则重叠。不传默认为空</p>
     */
    public $Branches;

    /**
     * @var boolean <p>推送关联分支时是否自动部署，默认 false</p>
     */
    public $AutoDeploy;

    /**
     * @var array <p>环境专属环境变量，创建后作用域固定为当前环境</p>
     */
    public $EnvVars;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param string $ProjectId <p>项目 ID</p>
     * @param string $Name <p>环境名称，2~32 个字符</p>
     * @param string $Slug <p>环境标识，2~32 个字符，仅支持字母、数字和中划线，且必须以字母或数字开头和结尾；项目内唯一（不区分大小写）。不传时由 Name 自动生成</p>
     * @param array $Branches <p>关联的 Git 分支规则列表，支持 glob 通配符，单条最长 255 个字符；不能与项目内其他环境的分支规则重叠。不传默认为空</p>
     * @param boolean $AutoDeploy <p>推送关联分支时是否自动部署，默认 false</p>
     * @param array $EnvVars <p>环境专属环境变量，创建后作用域固定为当前环境</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Slug",$param) and $param["Slug"] !== null) {
            $this->Slug = $param["Slug"];
        }

        if (array_key_exists("Branches",$param) and $param["Branches"] !== null) {
            $this->Branches = $param["Branches"];
        }

        if (array_key_exists("AutoDeploy",$param) and $param["AutoDeploy"] !== null) {
            $this->AutoDeploy = $param["AutoDeploy"];
        }

        if (array_key_exists("EnvVars",$param) and $param["EnvVars"] !== null) {
            $this->EnvVars = [];
            foreach ($param["EnvVars"] as $key => $value){
                $obj = new EnvironmentVariableInput();
                $obj->deserialize($value);
                array_push($this->EnvVars, $obj);
            }
        }
    }
}
